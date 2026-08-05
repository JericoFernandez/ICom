from sqlalchemy import Column, Integer, String, Boolean
from sqlalchemy.orm import relationship
from database.database import Base


class User(Base):
    __tablename__ = "users"

    id = Column(Integer, primary_key=True, index=True)
    username = Column(String(50), unique=True, nullable=False)
    email = Column(String(100), unique=True, nullable=False)
    
    profile_image = Column(String(255), nullable=True) #Users Profile (CLOUDINARY)

    password = Column(String(255), nullable=False)
    is_professional = Column(Boolean, default=False) #User if false, professional if true

    refresh_tokens = relationship("RefreshToken", back_populates="user", cascade="all, delete-orphan")
    materials = relationship("LearningMaterial", back_populates="uploader", cascade="all, delete-orphan")
