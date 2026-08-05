"""add material_clicks

Revision ID: 61393802e8c0
Revises: 4f9384e1b8b1
Create Date: 2025-09-27 16:42:22.092442

"""
from typing import Sequence, Union

from alembic import op
import sqlalchemy as sa


# revision identifiers, used by Alembic.
revision: str = '61393802e8c0'
down_revision: Union[str, Sequence[str], None] = '4f9384e1b8b1'
branch_labels: Union[str, Sequence[str], None] = None
depends_on: Union[str, Sequence[str], None] = None


def upgrade() -> None:
    """Upgrade schema."""
    pass


def downgrade() -> None:
    """Downgrade schema."""

    pass

    pass

