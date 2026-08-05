from sqlalchemy import Column, Integer, ForeignKey, DateTime
from sqlalchemy.orm import relationship
from datetime import datetime
from database.database import Base

class MaterialClick(Base):
    __tablename__ = "materials_clicks"

    id = Column(Integer, primary_key=True, index=True)
    material_id = Column(Integer, ForeignKey("learning_materials.id"), nullable=False)
    user_id = Column(Integer, ForeignKey("users.id"), nullable=False)
    clicked_at = Column(DateTime, default=datetime.utcnow)

    material = relationship("LearningMaterial", back_populates="clicks")
    user = relationship("User")