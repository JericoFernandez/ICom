"""merge heads

Revision ID: 5c3325df4a5f
Revises: 83022569e0d6, eff916158a3c
Create Date: 2025-09-22 11:04:56.721157

"""
from typing import Sequence, Union

from alembic import op
import sqlalchemy as sa


# revision identifiers, used by Alembic.
revision: str = '5c3325df4a5f'
down_revision: Union[str, Sequence[str], None] = ('83022569e0d6', 'eff916158a3c')
branch_labels: Union[str, Sequence[str], None] = None
depends_on: Union[str, Sequence[str], None] = None


def upgrade() -> None:
    """Upgrade schema."""
    pass


def downgrade() -> None:
    """Downgrade schema."""

    pass

    pass

