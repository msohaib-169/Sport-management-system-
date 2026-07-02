import json
import numpy as np
from pathlib import Path
from sklearn.ensemble import RandomForestClassifier
from sklearn.preprocessing import StandardScaler
import pickle
from typing import Dict, Any, List


class TeamWinPredictor:
    """ML model to predict winner between two teams."""

    def __init__(self, model_path='models/win_predictor.pkl'):
        self.model_path = model_path
        self.model = None
        self.scaler = None
        self.is_trained = False
        self.load_model()

    def extract_features(self, team1_stats, team2_stats):
        """Extract 4 main parameters as features."""
        features = [
            team1_stats.get('win_rate', 0.5),
            team1_stats.get('recent_performance', 0.5),
            team1_stats.get('avg_player_strength', 0.5),
            team1_stats.get('consistency_score', 0.5),
            team2_stats.get('win_rate', 0.5),
            team2_stats.get('recent_performance', 0.5),
            team2_stats.get('avg_player_strength', 0.5),
            team2_stats.get('consistency_score', 0.5),
            # Difference features
            team1_stats.get('win_rate', 0.5) - team2_stats.get('win_rate', 0.5),
            team1_stats.get('recent_performance', 0.5) - team2_stats.get('recent_performance', 0.5),
        ]
        return np.array([features])

    def train(self, matches_data):
        """Train model with historical match data."""
        X, y = [], []

        for match in matches_data:
            label = self._resolve_winner_label(match)
            if label is None:
                continue

            features = self.extract_features(
                match.get('team1_data', {}),
                match.get('team2_data', {})
            )
            X.append(features[0])
            # winner label: 1 means team1 won, 0 means team2 won
            y.append(label)

            # Mirror each sample by swapping teams so both classes always exist.
            mirrored = self.extract_features(
                match.get('team2_data', {}),
                match.get('team1_data', {})
            )
            X.append(mirrored[0])
            y.append(1 - label)

        if len(X) < 4:
            return {"status": "error", "message": f"Need at least 2 matches, got {len(X) // 2}"}

        X = np.array(X)
        y = np.array(y)

        # Normalize features
        self.scaler = StandardScaler()
        X_scaled = self.scaler.fit_transform(X)

        # Train model
        self.model = RandomForestClassifier(n_estimators=100, random_state=42, max_depth=8)
        self.model.fit(X_scaled, y)
        self.is_trained = True

        # Calculate accuracy
        accuracy = self.model.score(X_scaled, y)

        # Save model
        self.save_model()

        return {
            "status": "success",
            "samples": len(X),
            "accuracy": float(accuracy),
            "features": 10
        }

    @staticmethod
    def _resolve_winner_label(match: Dict[str, Any]):
        """Return winner label as 1 (team1) or 0 (team2)."""
        winner = match.get('winner')
        winner_id = match.get('winner_id')
        winning_team = match.get('winning_team')

        if winner in (1, "1"):
            return 1
        if winner in (2, "2"):
            return 0
        if winner_id in (1, "1"):
            return 1
        if winner_id in (2, "2"):
            return 0
        if winning_team in (1, "1", "team1", "TEAM1", "Team 1"):
            return 1
        if winning_team in (2, "2", "team2", "TEAM2", "Team 2"):
            return 0

        winner_name = str(match.get('winner_name', '')).strip()
        team1_name = str(match.get('team1_name', '')).strip()
        team2_name = str(match.get('team2_name', '')).strip()
        winning_team_name = str(winning_team).strip() if winning_team is not None else ''
        if winner_name and team1_name and winner_name == team1_name:
            return 1
        if winner_name and team2_name and winner_name == team2_name:
            return 0
        if winning_team_name and team1_name and winning_team_name == team1_name:
            return 1
        if winning_team_name and team2_name and winning_team_name == team2_name:
            return 0

        return None

    def predict(self, team1_stats, team2_stats):
        """Predict winner between two teams."""
        if not self.is_trained or self.model is None:
            return self._fallback_prediction(team1_stats, team2_stats)

        features = self.extract_features(team1_stats, team2_stats)

        try:
            X_scaled = self.scaler.transform(features)
            prob = self.model.predict_proba(X_scaled)[0]

            return {
                "team1_win_probability": float(prob[1]),
                "team2_win_probability": float(prob[0]),
                "predicted_winner": 1 if prob[1] > prob[0] else 2,
                "confidence": float(max(prob)),
                "model_type": "RandomForest"
            }
        except Exception:
            return self._fallback_prediction(team1_stats, team2_stats)

    def _fallback_prediction(self, team1_stats, team2_stats):
        """Weighted scoring method as fallback."""
        weights = {
            'win_rate': 0.4,
            'recent_performance': 0.3,
            'avg_player_strength': 0.2,
            'consistency_score': 0.1
        }

        score1 = sum(team1_stats.get(k, 0.5) * v for k, v in weights.items())
        score2 = sum(team2_stats.get(k, 0.5) * v for k, v in weights.items())

        total = score1 + score2
        prob1 = score1 / total if total > 0 else 0.5

        return {
            "team1_win_probability": round(prob1, 3),
            "team2_win_probability": round(1 - prob1, 3),
            "predicted_winner": 1 if prob1 > 0.5 else 2,
            "confidence": round(max(prob1, 1 - prob1), 3),
            "model_type": "WeightedScore"
        }

    def save_model(self):
        """Save trained model to disk."""
        Path(self.model_path).parent.mkdir(parents=True, exist_ok=True)
        with open(self.model_path, 'wb') as f:
            pickle.dump({
                'model': self.model,
                'scaler': self.scaler,
                'is_trained': self.is_trained
            }, f)

    def load_model(self):
        """Load trained model from disk."""
        if Path(self.model_path).exists():
            try:
                with open(self.model_path, 'rb') as f:
                    data = pickle.load(f)
                    self.model = data.get('model')
                    self.scaler = data.get('scaler')
                    self.is_trained = data.get('is_trained', False)
            except Exception as e:
                print(f"Error loading model: {e}")
                self.model = None
                self.scaler = None
                self.is_trained = False


class WinPredictorApp:
    """Main application to link dataset and model."""

    def __init__(self, dataset_path='data/match_data.json', model_path='models/win_predictor.pkl'):
        self.dataset_path = dataset_path
        self.predictor = TeamWinPredictor(model_path)
        self.team_stats_cache = {}
        self._warm_team_cache()

    def _warm_team_cache(self):
        """Load team stats from dataset so prediction works before explicit training."""
        loaded = self.load_dataset()
        if loaded.get("status") == "success":
            data = loaded.get("data", [])
            if isinstance(data, list):
                self.team_stats_cache = self.extract_team_stats(data)

    def _ensure_model_ready(self) -> Dict[str, Any]:
        """Train on-demand when model is not ready for ML prediction."""
        if self.predictor.is_trained and self.predictor.model is not None:
            return {"status": "success", "message": "model_already_trained"}

        train_result = self.train_from_dataset()
        if train_result.get("status") != "success":
            return train_result
        return {"status": "success", "message": "model_trained_on_demand"}

    def load_dataset(self):
        """Load matches dataset from JSON file."""
        if not Path(self.dataset_path).exists():
            return {"status": "error", "message": f"Dataset not found: {self.dataset_path}"}

        try:
            with open(self.dataset_path, 'r') as f:
                data = json.load(f)
            return {"status": "success", "data": data}
        except Exception as e:
            return {"status": "error", "message": str(e)}

    def save_dataset(self, matches_data):
        """Save full dataset to file."""
        Path(self.dataset_path).parent.mkdir(parents=True, exist_ok=True)
        with open(self.dataset_path, 'w') as f:
            json.dump(matches_data, f, indent=2)
        return {"status": "success", "path": self.dataset_path, "count": len(matches_data)}

    def add_match_data(self, match_data):
        """Append one match result into dataset."""
        loaded = self.load_dataset()
        dataset = loaded.get("data", []) if loaded.get("status") == "success" else []
        dataset.append(match_data)
        return self.save_dataset(dataset)

    def extract_team_stats(self, matches_data):
        """Extract unique team statistics from matches."""
        team_stats = {}

        for match in matches_data:
            # Team 1
            if 'team1_data' in match:
                t1 = match['team1_data']
                team_name = t1.get('team_name')
                if team_name:
                    team_stats[team_name] = {
                        "win_rate": t1.get('win_rate', 0.5),
                        "recent_performance": t1.get('recent_performance', 0.5),
                        "avg_player_strength": t1.get('avg_player_strength', 0.5),
                        "consistency_score": t1.get('consistency_score', 0.5)
                    }

            # Team 2
            if 'team2_data' in match:
                t2 = match['team2_data']
                team_name = t2.get('team_name')
                if team_name:
                    team_stats[team_name] = {
                        "win_rate": t2.get('win_rate', 0.5),
                        "recent_performance": t2.get('recent_performance', 0.5),
                        "avg_player_strength": t2.get('avg_player_strength', 0.5),
                        "consistency_score": t2.get('consistency_score', 0.5)
                    }

        return team_stats

    def train_from_dataset(self):
        """Train model using dataset."""
        # Load dataset
        result = self.load_dataset()
        if result["status"] == "error":
            return result

        matches_data = result["data"]

        # Train model
        train_result = self.predictor.train(matches_data)

        # Cache team stats
        self.team_stats_cache = self.extract_team_stats(matches_data)

        response = {
            "status": train_result.get("status"),
            "total_matches": len(matches_data),
            "samples_used": train_result.get("samples", 0),
            "accuracy": train_result.get("accuracy", 0),
            "teams_available": len(self.team_stats_cache),
            "teams": list(self.team_stats_cache.keys())
        }
        if train_result.get("status") != "success":
            response["message"] = train_result.get("message", "Training failed")
        return response

    def predict_match(self, team1_name, team2_name):
        """Predict match between two teams."""
        # Auto-train if needed to avoid constant 50-50 fallback output.
        model_status = self._ensure_model_ready()
        if model_status.get("status") != "success":
            return {
                "error": model_status.get("message", "Model training failed"),
                "details": model_status,
                "available_teams": list(self.team_stats_cache.keys())
            }

        # Check if teams exist in cache
        if team1_name not in self.team_stats_cache:
            return {
                "error": f"Team '{team1_name}' not found in dataset",
                "available_teams": list(self.team_stats_cache.keys())
            }

        if team2_name not in self.team_stats_cache:
            return {
                "error": f"Team '{team2_name}' not found in dataset",
                "available_teams": list(self.team_stats_cache.keys())
            }

        # Get team stats
        team1_stats = self.team_stats_cache[team1_name]
        team2_stats = self.team_stats_cache[team2_name]

        # Predict
        prediction = self.predictor.predict(team1_stats, team2_stats)
        prediction["team1"] = team1_name
        prediction["team2"] = team2_name

        return prediction

    def get_team_info(self, team_name):
        """Get statistics for a specific team."""
        if team_name in self.team_stats_cache:
            return self.team_stats_cache[team_name]
        return None
