"""Student Performance Analysis Model."""
import json
import pickle
from pathlib import Path
from typing import Dict, List, Any, Optional, Tuple
import numpy as np
from sklearn.ensemble import GradientBoostingRegressor
from sklearn.preprocessing import StandardScaler


class StudentPerformanceModel:
    """Analyze and calculate student performance metrics across teams, matches, sports, and events."""
    
    def __init__(
        self,
        players_dataset_path: str = 'data/players_data.json',
        model_path: str = 'models/performance_gradient_boosting.pkl'
    ):
        self.scaler = StandardScaler()
        self.players_dataset_path = players_dataset_path
        self.model_path = model_path
        self.gb_model: Optional[GradientBoostingRegressor] = None
        self.is_trained = False
        self.last_training_samples = 0
        self.load_model()
        
    def calculate_student_performance(self, student_data: Dict[str, Any]) -> Dict[str, Any]:
        """
        Calculate comprehensive performance metrics for a student.
        
        Args:
            student_data: Dictionary containing student information with relationships
            
        Returns:
            Dictionary with detailed performance metrics
        """
        student_id = student_data.get('id')
        
        performance = {
            'student_id': student_id,
            'student_name': student_data.get('name', 'N/A'),
            'email': student_data.get('email', 'N/A'),
            'department': student_data.get('department', 'N/A'),
            'total_score': 0,
            'performance_rating': 'N/A',
            'teams': self._calculate_team_metrics(student_data.get('teams', [])),
            'matches': self._calculate_match_metrics(student_data.get('match_results', [])),
            'sports': self._calculate_sport_metrics(student_data.get('sports', [])),
            'events': self._calculate_event_metrics(student_data.get('events', [])),
            'registrations': self._calculate_registration_metrics(student_data.get('registrations', [])),
            'achievements': self._calculate_achievements(student_data),
            'consistency_score': 0,
            'engagement_level': 'N/A'
        }
        
        # Calculate overall score with deterministic metrics first
        deterministic_score = self._calculate_total_score(performance)
        performance['total_score'] = deterministic_score
        performance['performance_rating'] = self._get_performance_rating(deterministic_score)
        performance['consistency_score'] = self._calculate_consistency(student_data)
        performance['engagement_level'] = self._calculate_engagement_level(student_data)

        # Replace score with Gradient Boosting prediction when model is available
        feature_row = self._build_player_feature_row(performance)
        predicted_score = self.predict_performance_score(feature_row)
        if predicted_score is not None:
            performance['total_score'] = predicted_score
            performance['performance_rating'] = self._get_performance_rating(predicted_score)
            performance['score_source'] = 'GradientBoosting'
        else:
            performance['score_source'] = 'RulesFallback'
        
        return performance
    
    def _calculate_team_metrics(self, teams: List[Dict[str, Any]]) -> Dict[str, Any]:
        """Calculate team-related metrics."""
        if not teams:
            return {
                'total_teams': 0,
                'teams_list': [],
                'avg_team_rating': 0,
                'captain_status': []
            }
        
        team_metrics = {
            'total_teams': len(teams),
            'teams_list': [],
            'avg_team_rating': 0,
            'captain_status': []
        }
        
        total_rating = 0
        for team in teams:
            team_info = {
                'team_id': team.get('id'),
                'team_name': team.get('name'),
                'sport': team.get('sport', 'N/A'),
                'members_count': team.get('member_count', 0),
                'is_captain': team.get('is_captain', False),
                'join_date': team.get('created_at'),
                'performance_in_team': team.get('performance_rating', 0)
            }
            team_metrics['teams_list'].append(team_info)
            total_rating += team.get('performance_rating', 0)
            
            if team.get('is_captain'):
                team_metrics['captain_status'].append(team.get('name'))
        
        team_metrics['avg_team_rating'] = total_rating / len(teams) if teams else 0
        return team_metrics
    
    def _calculate_match_metrics(self, match_results: List[Dict[str, Any]]) -> Dict[str, Any]:
        """Calculate match performance metrics."""
        if not match_results:
            return {
                'total_matches': 0,
                'matches_won': 0,
                'matches_lost': 0,
                'win_rate': 0,
                'avg_performance_score': 0,
                'recent_matches': []
            }
        
        matches_won = sum(1 for m in match_results if m.get('result') == 'win')
        matches_lost = sum(1 for m in match_results if m.get('result') == 'loss')
        
        match_metrics = {
            'total_matches': len(match_results),
            'matches_won': matches_won,
            'matches_lost': matches_lost,
            'win_rate': (matches_won / len(match_results) * 100) if match_results else 0,
            'avg_performance_score': np.mean([m.get('performance_score', 0) for m in match_results]),
            'recent_matches': [
                {
                    'match_id': m.get('id'),
                    'opponent': m.get('opponent'),
                    'result': m.get('result'),
                    'score': m.get('score'),
                    'date': m.get('date'),
                    'performance_score': m.get('performance_score', 0)
                } for m in match_results[-5:]  # Last 5 matches
            ]
        }
        
        return match_metrics
    
    def _calculate_sport_metrics(self, sports: List[Dict[str, Any]]) -> Dict[str, Any]:
        """Calculate sport-specific metrics."""
        if not sports:
            return {
                'total_sports': 0,
                'sports_list': [],
                'primary_sport': 'N/A',
                'sport_diversity': 0
            }
        
        sport_metrics = {
            'total_sports': len(sports),
            'sports_list': [],
            'primary_sport': sports[0].get('name', 'N/A') if sports else 'N/A',
            'sport_diversity': len(sports)
        }
        
        for sport in sports:
            sport_info = {
                'sport_id': sport.get('id'),
                'sport_name': sport.get('name'),
                'participation_level': sport.get('level', 'Intermediate'),
                'registration_date': sport.get('registered_date'),
                'achievements': sport.get('achievements', [])
            }
            sport_metrics['sports_list'].append(sport_info)
        
        return sport_metrics
    
    def _calculate_event_metrics(self, events: List[Dict[str, Any]]) -> Dict[str, Any]:
        """Calculate event participation metrics."""
        if not events:
            return {
                'total_events': 0,
                'events_attended': 0,
                'events_list': [],
                'event_participation_rate': 0
            }
        
        event_metrics = {
            'total_events': len(events),
            'events_attended': sum(1 for e in events if e.get('status') == 'attended'),
            'events_list': [],
            'event_participation_rate': 0
        }
        
        for event in events:
            event_info = {
                'event_id': event.get('id'),
                'event_name': event.get('name'),
                'event_type': event.get('type'),
                'status': event.get('status'),
                'date': event.get('date'),
                'registration_date': event.get('registered_date'),
                'performance': event.get('performance', 'N/A')
            }
            event_metrics['events_list'].append(event_info)
        
        event_metrics['event_participation_rate'] = (
            event_metrics['events_attended'] / len(events) * 100 if events else 0
        )
        
        return event_metrics
    
    def _calculate_registration_metrics(self, registrations: List[Dict[str, Any]]) -> Dict[str, Any]:
        """Calculate registration metrics."""
        if not registrations:
            return {
                'total_registrations': 0,
                'active_registrations': 0,
                'registration_status': []
            }
        
        registration_metrics = {
            'total_registrations': len(registrations),
            'active_registrations': sum(1 for r in registrations if r.get('status') == 'active'),
            'registration_status': []
        }
        
        for reg in registrations:
            reg_info = {
                'sport_name': reg.get('sport_name'),
                'status': reg.get('status'),
                'registration_date': reg.get('created_at')
            }
            registration_metrics['registration_status'].append(reg_info)
        
        return registration_metrics
    
    def _calculate_achievements(self, student_data: Dict[str, Any]) -> Dict[str, Any]:
        """Calculate student achievements."""
        achievements = {
            'badges': [],
            'awards': [],
            'milestones': []
        }
        
        # Check for various achievement conditions
        teams = student_data.get('teams', [])
        match_results = student_data.get('match_results', [])
        
        # Captain badge
        if any(t.get('is_captain') for t in teams):
            achievements['badges'].append({
                'name': 'Team Leader',
                'description': 'Captain of at least one team',
                'icon': '👑'
            })
        
        # Active participant
        if len(teams) >= 2:
            achievements['badges'].append({
                'name': 'Multi-Sport Athlete',
                'description': f'Participating in {len(teams)} teams',
                'icon': '⭐'
            })
        
        # Winning streak
        if match_results:
            recent_wins = sum(1 for m in match_results[-5:] if m.get('result') == 'win')
            if recent_wins >= 3:
                achievements['badges'].append({
                    'name': 'On Fire',
                    'description': f'Won {recent_wins} of last 5 matches',
                    'icon': '🔥'
                })
        
        return achievements
    
    def _calculate_total_score(self, performance: Dict[str, Any]) -> float:
        """Calculate total performance score."""
        score = 0
        
        # Team contribution (20%)
        team_rating = performance['teams'].get('avg_team_rating', 0)
        score += team_rating * 0.2
        
        # Match performance (30%)
        match_win_rate = performance['matches'].get('win_rate', 0)
        match_avg_score = performance['matches'].get('avg_performance_score', 0)
        score += (match_win_rate * 0.3) + (match_avg_score * 0.3)
        
        # Event participation (20%)
        event_rate = performance['events'].get('event_participation_rate', 0)
        score += event_rate * 0.2
        
        # Activity level (30%)
        total_teams = performance['teams'].get('total_teams', 0)
        total_sports = performance['sports'].get('total_sports', 0)
        activity_score = min(100, (total_teams + total_sports) * 10)
        score += activity_score * 0.3
        
        return min(100, max(0, score))
    
    def _get_performance_rating(self, score: float) -> str:
        """Get performance rating based on score."""
        if score >= 90:
            return 'Excellent'
        elif score >= 75:
            return 'Very Good'
        elif score >= 60:
            return 'Good'
        elif score >= 45:
            return 'Average'
        elif score >= 30:
            return 'Below Average'
        else:
            return 'Needs Improvement'
    
    def _calculate_consistency(self, student_data: Dict[str, Any]) -> float:
        """Calculate consistency score."""
        match_results = student_data.get('match_results', [])
        if not match_results or len(match_results) < 2:
            return 0
        
        scores = [m.get('performance_score', 0) for m in match_results]
        variance = np.var(scores) if scores else 0
        # Convert variance to consistency score (0-100)
        consistency = max(0, 100 - (variance * 2))
        return min(100, consistency)
    
    def _calculate_engagement_level(self, student_data: Dict[str, Any]) -> str:
        """Calculate engagement level."""
        teams = len(student_data.get('teams', []))
        sports = len(student_data.get('sports', []))
        events = len(student_data.get('events', []))
        total_activity = teams + sports + events
        
        if total_activity >= 10:
            return 'Ultra High'
        elif total_activity >= 7:
            return 'Very High'
        elif total_activity >= 4:
            return 'High'
        elif total_activity >= 2:
            return 'Moderate'
        elif total_activity >= 1:
            return 'Low'
        else:
            return 'Minimal'
    
    def get_performance_leaderboard(self, students_data: List[Dict[str, Any]]) -> List[Dict[str, Any]]:
        """Generate performance leaderboard for all students."""
        leaderboard = []
        
        for student_data in students_data:
            performance = self.calculate_student_performance(student_data)
            leaderboard.append(performance)
        
        # Sort by total score
        leaderboard.sort(key=lambda x: x['total_score'], reverse=True)
        
        # Add rank
        for idx, student in enumerate(leaderboard, 1):
            student['rank'] = idx
        
        return leaderboard
    
    def compare_students(self, student1_data: Dict[str, Any], student2_data: Dict[str, Any]) -> Dict[str, Any]:
        """Compare performance between two students."""
        perf1 = self.calculate_student_performance(student1_data)
        perf2 = self.calculate_student_performance(student2_data)
        
        comparison = {
            'student1': {
                'name': perf1['student_name'],
                'total_score': perf1['total_score'],
                'rating': perf1['performance_rating']
            },
            'student2': {
                'name': perf2['student_name'],
                'total_score': perf2['total_score'],
                'rating': perf2['performance_rating']
            },
            'metrics_comparison': {
                'match_performance': {
                    'student1': perf1['matches']['win_rate'],
                    'student2': perf2['matches']['win_rate']
                },
                'team_rating': {
                    'student1': perf1['teams']['avg_team_rating'],
                    'student2': perf2['teams']['avg_team_rating']
                },
                'event_participation': {
                    'student1': perf1['events']['event_participation_rate'],
                    'student2': perf2['events']['event_participation_rate']
                },
                'consistency': {
                    'student1': perf1['consistency_score'],
                    'student2': perf2['consistency_score']
                }
            },
            'winner': perf1['student_name'] if perf1['total_score'] > perf2['total_score'] else perf2['student_name']
        }
        
        return comparison

    # PLAYER RANKING FUNCTIONALITY

    def calculate_player_rating(self, player_data: Dict[str, Any]) -> float:
        """Calculate overall player rating (GB model first, then weighted fallback)."""
        model_score = self.predict_performance_score(player_data)
        if model_score is not None:
            return model_score

        weights = {
            'recent_form_score': 0.35,
            'career_rating': 0.25,
            'fitness_score': 0.20,
            'consistency_score': 0.20
        }
        return sum(player_data.get(k, 0) * v for k, v in weights.items())

    @staticmethod
    def assign_medal(rank: int) -> str:
        """Assign medal based on rank."""
        medals = {1: 'GOLD', 2: 'SILVER', 3: 'BRONZE'}
        return medals.get(rank, 'NO_MEDAL')

    @staticmethod
    def assess_risk(fitness_score: float) -> str:
        """Assess player risk based on fitness."""
        return 'HIGH_RISK' if fitness_score < 40 else 'OK'

    def rank_players(self, players_data: List[Dict[str, Any]]) -> Dict[str, Any]:
        """Rank players by overall performance."""
        results = []

        # Calculate rating for each player
        for player in players_data:
            rating = self.calculate_player_rating(player)
            results.append({
                'player_id': player.get('player_id'),
                'name': player.get('name'),
                'overall_rating': round(rating, 2),
                'recent_form_score': player.get('recent_form_score', 0),
                'career_rating': player.get('career_rating', 0),
                'fitness_score': player.get('fitness_score', 0),
                'consistency_score': player.get('consistency_score', 0)
            })

        # Sort by rating
        results.sort(key=lambda x: x['overall_rating'], reverse=True)

        # Assign rank, medals, and risk
        for idx, result in enumerate(results, start=1):
            result['rank'] = idx
            result['medal'] = self.assign_medal(idx)
            result['risk'] = self.assess_risk(result['fitness_score'])

        return {
            'total_players': len(players_data),
            'ranked_players': results,
            'rating_model': 'GradientBoosting' if self.is_trained else 'WeightedScore'
        }

    def suggest_best_player(self, players_data: List[Dict[str, Any]]) -> Dict[str, Any]:
        """Return best player recommendation using the ranking model."""
        ranked = self.rank_players(players_data)
        ranked_players = ranked.get('ranked_players', [])
        if not ranked_players:
            return {
                'status': 'error',
                'message': 'No player data provided',
                'best_player': None,
                'performance_index': 0,
                'rating_model': ranked.get('rating_model', 'WeightedScore')
            }

        best = ranked_players[0]
        return {
            'status': 'success',
            'best_player': best,
            'performance_index': best.get('overall_rating', 0),
            'rating_model': ranked.get('rating_model', 'WeightedScore')
        }

    def _build_player_feature_row(self, performance: Dict[str, Any]) -> Dict[str, float]:
        """Map performance metrics to model feature schema."""
        recent_form_score = float(performance.get('matches', {}).get('avg_performance_score', 0))
        career_rating = float(
            (performance.get('teams', {}).get('avg_team_rating', 0) * 0.6) +
            (performance.get('events', {}).get('event_participation_rate', 0) * 0.4)
        )
        fitness_score = float(
            min(100, (performance.get('sports', {}).get('sport_diversity', 0) * 25) +
                (performance.get('registrations', {}).get('active_registrations', 0) * 10))
        )
        consistency_score = float(performance.get('consistency_score', 0))

        return {
            'recent_form_score': recent_form_score,
            'career_rating': career_rating,
            'fitness_score': fitness_score,
            'consistency_score': consistency_score
        }

    def _extract_xy_from_dataset(self, dataset: List[Dict[str, Any]]) -> Tuple[np.ndarray, np.ndarray]:
        """Extract feature matrix and target vector from training dataset."""
        x_rows: List[List[float]] = []
        y_values: List[float] = []

        for row in dataset:
            recent_form_score = float(row.get('recent_form_score', 0))
            career_rating = float(row.get('career_rating', 0))
            fitness_score = float(row.get('fitness_score', 0))
            consistency_score = float(row.get('consistency_score', 0))

            # If target score is absent, derive one from existing feature weights.
            target_score = row.get('target_score')
            if target_score is None:
                target_score = (
                    (recent_form_score * 0.35) +
                    (career_rating * 0.25) +
                    (fitness_score * 0.20) +
                    (consistency_score * 0.20)
                )

            x_rows.append([recent_form_score, career_rating, fitness_score, consistency_score])
            y_values.append(float(target_score))

        return np.array(x_rows), np.array(y_values)

    def train_performance_model_from_dataset(self, dataset_path: Optional[str] = None) -> Dict[str, Any]:
        """Train Gradient Boosting model from JSON players dataset."""
        source_path = dataset_path or self.players_dataset_path
        path_obj = Path(source_path)

        if not path_obj.exists():
            return {"status": "error", "message": f"Dataset not found: {source_path}"}

        try:
            dataset = json.loads(path_obj.read_text())
        except Exception as exc:
            return {"status": "error", "message": f"Invalid dataset JSON: {exc}"}

        if not isinstance(dataset, list) or len(dataset) < 5:
            return {"status": "error", "message": "Need at least 5 player records for training"}

        x, y = self._extract_xy_from_dataset(dataset)
        self.scaler = StandardScaler()
        x_scaled = self.scaler.fit_transform(x)

        self.gb_model = GradientBoostingRegressor(
            n_estimators=300,
            learning_rate=0.05,
            max_depth=3,
            random_state=42
        )
        self.gb_model.fit(x_scaled, y)
        train_r2 = float(self.gb_model.score(x_scaled, y))

        self.is_trained = True
        self.last_training_samples = len(dataset)
        self.save_model()

        return {
            "status": "success",
            "model_type": "GradientBoostingRegressor",
            "samples": len(dataset),
            "train_r2": train_r2,
            "features": ["recent_form_score", "career_rating", "fitness_score", "consistency_score"],
            "model_path": self.model_path,
        }

    def predict_performance_score(self, player_data: Dict[str, Any]) -> Optional[float]:
        """Predict performance score using trained Gradient Boosting model."""
        if not self.is_trained or self.gb_model is None:
            return None

        try:
            x = np.array([[
                float(player_data.get('recent_form_score', 0)),
                float(player_data.get('career_rating', 0)),
                float(player_data.get('fitness_score', 0)),
                float(player_data.get('consistency_score', 0)),
            ]])
            x_scaled = self.scaler.transform(x)
            pred = float(self.gb_model.predict(x_scaled)[0])
            return round(min(100, max(0, pred)), 2)
        except Exception:
            return None

    def save_model(self):
        """Persist Gradient Boosting model and scaler."""
        Path(self.model_path).parent.mkdir(parents=True, exist_ok=True)
        with open(self.model_path, 'wb') as f:
            pickle.dump({
                'model': self.gb_model,
                'scaler': self.scaler,
                'is_trained': self.is_trained,
                'last_training_samples': self.last_training_samples,
            }, f)

    def load_model(self):
        """Load persisted Gradient Boosting model if present."""
        path_obj = Path(self.model_path)
        if not path_obj.exists():
            return

        try:
            with open(path_obj, 'rb') as f:
                data = pickle.load(f)
            self.gb_model = data.get('model')
            self.scaler = data.get('scaler', StandardScaler())
            self.is_trained = bool(data.get('is_trained', self.gb_model is not None))
            self.last_training_samples = int(data.get('last_training_samples', 0))
        except Exception:
            self.gb_model = None
            self.is_trained = False
            self.last_training_samples = 0

    def get_model_status(self) -> Dict[str, Any]:
        """Expose performance model runtime status."""
        return {
            "model_type": "GradientBoostingRegressor",
            "is_trained": self.is_trained,
            "players_dataset_path": self.players_dataset_path,
            "model_path": self.model_path,
            "last_training_samples": self.last_training_samples,
        }
