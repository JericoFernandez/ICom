from pydantic import BaseModel
from datetime import datetime
from schemas.UserSchema import UserResponse

class ActivityLogResponse(BaseModel):
    id: int
    action: str
    target_type: str
    target_id: int
    timestamp: datetime
    user: UserResponse

    class Config:
        orm_mode = True