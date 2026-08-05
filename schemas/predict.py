from pydantic import BaseModel
from typing import List, Tuple, Optional

class LandmarkResponse(BaseModel):
    landmarks: List[List[Tuple[float, float, float]]]

class PredictionResponse(BaseModel):
    letter: Optional[str]  # the predicted sign, e.g., "A"
    confidence: Optional[float]  # probability/confidence of prediction