from pydantic import BaseModel, EmailStr
from typing import Optional


#User Create
class UserCreate(BaseModel):
    username: str
    email: EmailStr
    password: str
    is_professional: Optional[bool] = False

#User update
class UserUpdate(BaseModel):
    username: Optional[str] = None
    email: Optional[EmailStr] = None
    password: Optional[str] = None
    is_professional: Optional[bool] = None

#User Response 
class UserResponse(BaseModel):
    id: int
    username: str
    email: EmailStr
    is_professional: bool
    profile_image: Optional[str] = None

    class Config:
        orm_mode = True