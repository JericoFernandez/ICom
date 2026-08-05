from sqlalchemy import Column, Integer, String, ForeignKey, DateTime, Enum, Boolean
from sqlalchemy.orm import relationship
from datetime import datetime
import enum
from database.database import Base

#for file types (Enum)
class FileType(str, enum.Enum):
    video = "video"
    image = "image"
    pdf = "pdf"

class LearningMaterial(Base):
    __tablename__ = "learning_materials"

    id = Column(Integer, primary_key=True, index = True)
    title = Column(String(255), nullable = False)
    description = Column(String(500), nullable=True)
    file_type = Column(Enum(FileType), nullable = False)
    file_path = Column(String(500), nullable = False)

    uploaded_by = Column(Integer, ForeignKey("users.id", ondelete="CASCADE"))
    created_at = Column(DateTime, default=datetime.utcnow)
    is_public = Column(Boolean, default=True)  # ✅ Add this line if missing

    uploader = relationship("User", back_populates="materials")
    clicks = relationship("MaterialClick", back_populates="material", cascade="all, delete-orphan")