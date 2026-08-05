from fastapi import APIRouter, Depends, HTTPException, Body
from sqlalchemy.orm import Session
from models.RefreshTokenModel import RefreshToken
from database.database import get_db

router = APIRouter()

@router.post("/logout")
def logout(refresh_token: str = Body(..., embed=True), db: Session = Depends(get_db)):
    token_entry = db.query(RefreshToken).filter(RefreshToken.token == refresh_token).first()
    if not token_entry:
        raise HTTPException(status_code=400, detail="Invalid refresh token")

    db.delete(token_entry)
    db.commit()

    return {"message": "Successfully logged out"}
