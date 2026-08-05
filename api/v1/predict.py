from fastapi import APIRouter, UploadFile, File
from core.mediapipe_service import MediaPipeService
from schemas.predict import PredictionResponse

import numpy as np
import joblib

router = APIRouter()
mediapipe_service = MediaPipeService()
clf = joblib.load("models/sign_model.kt")

@router.post("/predict", response_model=PredictionResponse)
async def predict(file: UploadFile = File(...)):
    contents = await file.read()
    landmarks = mediapipe_service.process_image(contents)

    if not landmarks:
        return {"letter": None, "confidence": 0.0}

    features = np.array(landmarks[0]).flatten().reshape(1, -1)
    pred = clf.predict(features)[0]
    prob = max(clf.predict_proba(features)[0])

    return {"letter": pred, "confidence": float(prob), "landmarks": landmarks}
