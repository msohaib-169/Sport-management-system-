import json
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import List, Dict, Any, Optional, Union
from pathlib import Path
import sys

# Add backend root to path so models package can be imported
ROOT_DIR = Path(__file__).parent
sys.path.insert(0, str(ROOT_DIR))

from models.student_performance import StudentPerformanceModel
from models.win_prediction_registry import WinPredictorApp

config = {}
config_path = ROOT_DIR / 'config.json'
if config_path.exists():
    try:
        config = json.loads(config_path.read_text())
    except Exception:
        config = {}


def _resolve_backend_path(config_key: str, default_relative_path: str) -> str:
    """Resolve config path relative to Backend root if needed."""
    raw_path = config.get(config_key, default_relative_path)
    path = Path(raw_path)
    if not path.is_absolute():
        path = ROOT_DIR / path
    return str(path)

# Initialize FastAPI app
app = FastAPI(
    title="University Sports Backend",
    description="ML-powered backend for student sports performance analytics",
    version="1.0.0"
)

# Add CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Initialize models
performance_model = StudentPerformanceModel(
    players_dataset_path=_resolve_backend_path('players_data_path', 'data/players_data.json'),
    model_path=_resolve_backend_path('performance_model_path', 'models/performance_gradient_boosting.pkl')
)
win_predictor_app = WinPredictorApp(
    dataset_path=_resolve_backend_path('dataset_path', 'data/match_data.json'),
    model_path=_resolve_backend_path('model_path', 'models/win_predictor.pkl')
)


# REQUEST MODELS 

class Player(BaseModel):
    """Player data for ranking."""
    player_id: Optional[str] = None
    id: Optional[Union[str, int]] = None
    name: str
    recent_form_score: float
    career_rating: float
    fitness_score: float
    consistency_score: float


class Student(BaseModel):
    """Student data for performance analysis."""
    id: Union[str, int]
    name: str
    email: str
    department: str
    teams: List[Dict[str, Any]] = []
    match_results: List[Dict[str, Any]] = []
    sports: List[Dict[str, Any]] = []
    events: List[Dict[str, Any]] = []
    registrations: List[Dict[str, Any]] = []


class MatchPredictionRequest(BaseModel):
    """Request for match prediction."""
    team1_name: str
    team2_name: str


def _normalize_player_payload(players: List[Player]) -> List[Dict[str, Any]]:
    """Normalize player payload so API accepts both `player_id` and `id` keys."""
    normalized = []
    for player in players:
        row = player.dict()
        player_id = row.get("player_id")
        if player_id in (None, ""):
            fallback_id = row.get("id")
            player_id = str(fallback_id) if fallback_id not in (None, "") else ""
        row["player_id"] = player_id
        normalized.append(row)
    return normalized


#  API ENDPOINTS 

@app.post("/rank-players", tags=["Player Ranking"])
def rank_players(players: List[Player]) -> Dict[str, Any]:
    """Rank players based on comprehensive performance metrics."""
    player_dicts = _normalize_player_payload(players)
    return performance_model.rank_players(player_dicts)


@app.post("/best-player", tags=["Player Ranking"])
def best_player(players: List[Player]) -> Dict[str, Any]:
    """Suggest best player using the trained performance model."""
    player_dicts = _normalize_player_payload(players)
    return performance_model.suggest_best_player(player_dicts)


@app.post("/student-performance", tags=["Student Performance"])
def calculate_student_performance(student: Student) -> Dict[str, Any]:
    """Calculate detailed performance metrics for a student."""
    return performance_model.calculate_student_performance(student.dict())


@app.post("/api/performance/student", tags=["Student Performance"])
def calculate_student_performance_legacy(student: Student) -> Dict[str, Any]:
    """Backward-compatible alias for legacy frontend route."""
    return performance_model.calculate_student_performance(student.dict())


@app.post("/student-leaderboard", tags=["Student Performance"])
def get_leaderboard(students: List[Student]) -> List[Dict[str, Any]]:
    """Generate performance leaderboard for students."""
    student_dicts = [s.dict() for s in students]
    return performance_model.get_performance_leaderboard(student_dicts)


@app.post("/compare-students", tags=["Student Performance"])
def compare_students(student1: Student, student2: Student) -> Dict[str, Any]:
    """Compare performance between two students."""
    return performance_model.compare_students(student1.dict(), student2.dict())


@app.post("/predict-match", tags=["Match Prediction"])
def predict_match(request: MatchPredictionRequest) -> Dict[str, Any]:
    """Predict match outcome between two teams."""
    return win_predictor_app.predict_match(request.team1_name, request.team2_name)


@app.post("/train-predictor", tags=["Model Training"])
def train_predictor() -> Dict[str, Any]:
    """Train the match predictor model."""
    return win_predictor_app.train_from_dataset()


@app.post("/train-performance-model", tags=["Model Training"])
def train_performance_model() -> Dict[str, Any]:
    """Train student performance model (Gradient Boosting) from dataset."""
    return performance_model.train_performance_model_from_dataset()


@app.get("/performance-model-status", tags=["Model Training"])
def performance_model_status() -> Dict[str, Any]:
    """Get status for student performance model."""
    return performance_model.get_model_status()


@app.get("/team-info/{team_name}", tags=["Team Info"])
def get_team_info(team_name: str) -> Dict[str, Any]:
    """Get statistics for a specific team."""
    info = win_predictor_app.get_team_info(team_name)
    if info:
        return {"team_name": team_name, "stats": info}
    return {"error": f"Team '{team_name}' not found"}


@app.get("/health", tags=["Health"])
def health_check() -> Dict[str, str]:
    """Health check endpoint."""
    return {"status": "healthy", "message": "Backend is running"}



if __name__ == "__main__":
    import uvicorn
    print("Starting FastAPI server...")
    uvicorn.run(
        app,
        host="0.0.0.0",
        port=5000,
        log_level="info"
    )
