from sqlalchemy import Column, Integer, String, ForeignKey, DateTime, func
from sqlalchemy.orm import relationship
from database.database import Base

class ActivityLog(Base):
    __tablename__ = "activity_logs"

    id = Column(Integer, primary_key=True, index=True)
    user_id = Column(Integer, ForeignKey("users.id", ondelete="CASCADE"))
    action = Column(String(50), nullable=False)
    target_id = Column(Integer, nullable=False)
    target_type = Column(String(50), nullable=False, default="material")
    timestamp = Column(DateTime(timezone=True), server_default=func.now())

    user = relationship("User", backref="activities")