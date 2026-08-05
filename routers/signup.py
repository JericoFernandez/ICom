from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.orm import Session
from passlib.context import CryptContext
from typing import List

from models.UserModel import User
from schemas.UserSchema import UserResponse, UserCreate
import database.database as database

router = APIRouter()
pwd_context = CryptContext(schemes=["bcrypt"], deprecated="auto")

#Get all users
@router.get("/signup", response_model=List[UserResponse])
def get_users(db: Session = Depends(database.get_db)):
    users = db.query(User).all()
    return users
    
#Get users by id's
@router.get("/signup/{user_id}", response_model=UserResponse)
def get_user(user_id: int, db: Session = Depends(database.get_db)):
    user = db.query(User).filter(User.id == user_id).first()
    if not user:
        raise HTTPException(status_code=404, detail="User not found")
    return user

@router.post("/signup", response_model=UserResponse)
def signup(user: UserCreate, db: Session = Depends(database.get_db)):
    # check if user already exists
    existing_user = db.query(User).filter(
        (User.email == user.email) | (User.username == user.username)
    ).first()
    if existing_user:
        raise HTTPException(status_code=400, detail="Username or Email already exists")

    # hash password
    hashed_password = pwd_context.hash(user.password)

    # create new user
    new_user = User(
        username=user.username,
          email=user.email, 
          password=hashed_password,
          is_professional=user.is_professional or False
          )
    
    db.add(new_user)
    db.commit()
    db.refresh(new_user)

    return new_user
