from logging.config import fileConfig

from sqlalchemy import create_engine, pool

from sqlalchemy import engine_from_config, pool

from alembic import context
import sys
import os

# --- Make sure Alembic can find your app code ---
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
sys.path.append(os.path.join(BASE_DIR, ".."))

from database.database import DATABASE_URL, Base
from models import *  # noqa: F401,F403  <-- Import all models so Alembic can detect them

# --- Alembic Config ---
config = context.config

# Logging
if config.config_file_name is not None:
    fileConfig(config.config_file_name)

# Use your DATABASE_URL instead of alembic.ini's default
config.set_main_option("sqlalchemy.url", DATABASE_URL)

# This is the MetaData object Alembic needs
target_metadata = Base.metadata


def run_migrations_offline() -> None:
    """Run migrations in 'offline' mode."""
    url = config.get_main_option("sqlalchemy.url")
    context.configure(
        url=url,
        target_metadata=target_metadata,
        literal_binds=True,
        dialect_opts={"paramstyle": "named"},
    )

    with context.begin_transaction():
        context.run_migrations()


def run_migrations_online() -> None:
    """Run migrations in 'online' mode."""

    connectable = create_engine(DATABASE_URL, poolclass=pool.NullPool)

    connectable = engine_from_config(
        config.get_section(config.config_ini_section, {}),
        prefix="sqlalchemy.",
        poolclass=pool.NullPool,
    )


    with connectable.connect() as connection:
        context.configure(
            connection=connection, target_metadata=target_metadata

            )
        
        with context.begin_transaction():
            context.run_migrations()


if context.is_offline_mode():
    run_migrations_offline()
else:
    run_migrations_online()

if context.is_offline_mode():
    run_migrations_offline()
else:
    run_migrations_online()

