from pydantic import BaseModel

class DashboardStats(BaseModel):
    total_materials:int
    total_clicks:int
    unique_users_clicked:int