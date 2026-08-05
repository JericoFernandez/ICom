from pydantic import BaseModel, EmailStr
from typing import Optional
from datetime import datetime
from enum import Enum

# Define file types
class FileType(str, Enum):
    video = "video"
    image = "image"
    pdf = "pdf"

#Learning Material
class LearningMaterialCreate(BaseModel):
    title: str
    description: Optional[str] = None
    file_type: FileType
    filename: str
    user_id: int

class LearningMaterialResponse(BaseModel):
    id: int
    title: str
    description: Optional[str] = None
    file_type: FileType
    file_path: str
    uploaded_by: int
    created_at: datetime
    is_public: bool = True

    class Config:
        orm_mode = True