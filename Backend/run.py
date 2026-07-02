import sys
from pathlib import Path
import uvicorn

# Add project root to path
sys.path.insert(0, str(Path(__file__).parent))

if __name__ == "__main__":
    print("Starting ML Backend Server with FastAPI...")
    print("Server will be available at: http://localhost:5000")
    print("\nAPI Documentation:")
    print("  - Swagger UI: http://localhost:5000/docs")
    print("  - ReDoc: http://localhost:5000/redoc")
    print("\nPress Ctrl+C to stop the server.")
    
    # Run the FastAPI app using uvicorn
    uvicorn.run(
        "app:app",
        host="0.0.0.0",
        port=5000,
        reload=False,
        log_level="info"
    )

