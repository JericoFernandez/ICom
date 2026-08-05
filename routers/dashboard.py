from fastapi import APIRouter, Depends, Query
from sqlalchemy.orm import Session
from sqlalchemy import func
import database.database as database
from models.LearningMaterialsModel import LearningMaterial
from models.MaterialClickModel import MaterialClick
from schemas.material_click import MaterialClickCreate
from schemas.dashboard import DashboardStats
from fastapi import HTTPException
from typing import Optional

router = APIRouter()


@router.get("/", response_model=DashboardStats)
def get_dashboard_stats(db: Session = Depends(database.get_db)):
    total_materials = db.query(LearningMaterial).count()
    total_clicks = db.query(MaterialClick).count()
    unique_users_clicked = db.query(MaterialClick.user_id).distinct().count()

    return DashboardStats(
        total_materials=total_materials,
        total_clicks=total_clicks,
        unique_users_clicked=unique_users_clicked
    )


@router.get("/material/{material_id}")
def get_material_stats(material_id: int, db: Session = Depends(database.get_db)):
    material = db.query(LearningMaterial).filter(LearningMaterial.id == material_id).first()

    if not material:
        raise HTTPException(status_code=404, detail="Material Not Found")

    click_count = db.query(MaterialClick).filter(
        MaterialClick.material_id == material_id
    ).count()

    unique_users = db.query(MaterialClick.user_id).filter(
        MaterialClick.material_id == material_id
    ).distinct().count()

    return {
        "material_id": material_id,
        "title": material.title,
        "click_count": click_count,
        "unique_users_clicked": unique_users
    }


@router.get("/materials")
def get_all_materials_stats(db: Session = Depends(database.get_db)):
    materials = db.query(LearningMaterial).all()
    result = []

    for material in materials:
        click_count = db.query(MaterialClick).filter(
            MaterialClick.material_id == material.id
        ).count()

        unique_users = db.query(MaterialClick.user_id).filter(
            MaterialClick.material_id == material.id
        ).distinct().count()

        result.append({
            "material_id": material.id,
            "title": material.title,
            "file_type": material.file_type,
            "click_count": click_count,
            "unique_users_clicked": unique_users,
            "created_at": material.created_at
        })

    return result


# ✅ NEW: Get materials stats for a specific user (professor's materials)
@router.get("/user/{user_id}/materials")
def get_user_materials_stats(user_id: int, db: Session = Depends(database.get_db)):
    """Get click analytics for all materials uploaded by a specific user"""
    materials = db.query(LearningMaterial).filter(
        LearningMaterial.uploaded_by == user_id
    ).all()

    if not materials:
        return []

    result = []
    for material in materials:
        click_count = db.query(MaterialClick).filter(
            MaterialClick.material_id == material.id
        ).count()

        unique_users = db.query(MaterialClick.user_id).filter(
            MaterialClick.material_id == material.id
        ).distinct().count()

        # Get recent clicks (last 5)
        recent_clicks = db.query(MaterialClick).filter(
            MaterialClick.material_id == material.id
        ).order_by(MaterialClick.clicked_at.desc()).limit(5).all()

        result.append({
            "material_id": material.id,
            "title": material.title,
            "file_type": material.file_type,
            "is_public": material.is_public,
            "click_count": click_count,
            "unique_users_clicked": unique_users,
            "created_at": material.created_at,
            "recent_clicks": [
                {
                    "user_id": click.user_id,
                    "clicked_at": click.clicked_at
                } for click in recent_clicks
            ]
        })

    return result


@router.post("/click")
def record_click(click: MaterialClickCreate, db: Session = Depends(database.get_db)):
    """Record a material click"""
    # Check if material exists
    material = db.query(LearningMaterial).filter(LearningMaterial.id == click.material_id).first()
    if not material:
        raise HTTPException(status_code=404, detail="Material not found")

    # Create new click record
    new_click = MaterialClick(material_id=click.material_id, user_id=click.user_id)
    db.add(new_click)
    db.commit()
    db.refresh(new_click)

    return {
        "message": "Click recorded successfully",
        "material_id": new_click.material_id,
        "user_id": new_click.user_id,
        "clicked_at": new_click.clicked_at
    }