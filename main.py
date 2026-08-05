from fastapi import FastAPI
from api.v1 import predict
from fastapi.staticfiles import StaticFiles
from pathlib import Path
import os

# Database imports
import database.database as database
from database.database import Base
from models.UserModel import User
from models.LearningMaterialsModel import LearningMaterial

# Routers
from routers.signup import router as signup_router
from routers.login import router as login_router
from routers.logout import router as logout_router
from routers.users import router as users_router
from routers.materials import router as materials_router
from routers.users import router as upload_router
from routers.dashboard import router as dashboard_router

# Middleware
from middleware.cors import add_cors

# Create FastAPI app
app = FastAPI(
    title="Sign Language Backend",
    version="1.0.0"
)

# --- Create tables ---
Base.metadata.create_all(bind=database.engine)

# --- Serve uploaded files statically ---
BASE_DIR = Path(__file__).resolve().parent
UPLOAD_FOLDER = BASE_DIR / "uploads"
UPLOAD_FOLDER.mkdir(exist_ok=True)


print(f"📂 Serving uploads from: {UPLOAD_FOLDER}")
print(f"📂 Serving uploads from: {UPLOAD_FOLDER}")
print("📂 Exists:", os.path.exists(UPLOAD_FOLDER))
print("📂 Contains:", os.listdir(UPLOAD_FOLDER))

@app.get("/test-upload")
def test_upload():
    return {"files": os.listdir(UPLOAD_FOLDER)}

app.mount("/uploads", StaticFiles(directory=str(UPLOAD_FOLDER)), name="uploads")

# --- Add CORS ---
add_cors(app)

# --- Include routers ---
app.include_router(signup_router, prefix="/auth", tags=["Authentication"])
app.include_router(login_router, prefix="/auth", tags=["Authentication"])
app.include_router(logout_router, prefix="/auth", tags=["Authentication"])
app.include_router(users_router, prefix="/users", tags=["Users"])
app.include_router(materials_router, prefix="/materials", tags=["Materials"])
app.include_router(upload_router, prefix="/files", tags=["Files"])
app.include_router(predict.router, prefix="/api/v1")
app.include_router(dashboard_router, prefix="/dashboard", tags=["Dashboard"])
