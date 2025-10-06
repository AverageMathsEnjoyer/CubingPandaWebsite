"""This file gets CubingPanda stats."""

# importing
import discord
from discord.ext import commands
from dotenv import load_dotenv
import os
import datetime
import pyodbc
import asyncio

load_dotenv()

# set the discord intents
intents = discord.Intents.default()
intents.members = True
intents.presences = True

# currently cubingpanda. my bot testing id:1002685307570880532
target_server_id = 944820398518837258
update_interval_minutes = 10  # minutes

bot = commands.Bot(command_prefix="!", intents=intents)
DB_PATH = r"C:\xampp\data\cubingpanda\bot-data\guild_stats.accdb"


def update_server_stats(
    server_id, server_name,
    channel_count, member_count,
    non_offline_count
):
    """Update Database."""
    # Connection string (Microsoft Access via ODBC driver)
    conn_str = (
        r"Driver={Microsoft Access Driver (*.mdb, *.accdb)};"
        f"DBQ={DB_PATH};"
    )
    try:
        conn = pyodbc.connect(conn_str)
        cursor = conn.cursor()
        # Check if server already exists
        cursor.execute(
            "SELECT ID FROM ServerStats WHERE ServerID = ?",
            server_id)
        row = cursor.fetchone()
        # get the current time to update database
        now = datetime.datetime.now()
        if row:
            # Update existing row using SQL
            cursor.execute(
                """
                UPDATE ServerStats
                SET ServerName = ?,
                    ChannelCount = ?,
                    MemberCount = ?,
                    NonOfflineCount = ?,
                    RecordedAt = ?
                WHERE ServerID = ?
                """,
                (
                    server_name,
                    channel_count,
                    member_count,
                    non_offline_count,
                    now,
                    server_id
                )
            )

        else:
            # Insert new row (SQL)
            cursor.execute(
                """
                INSERT INTO ServerStats (
                    ServerID,
                    ServerName,
                    ChannelCount,
                    MemberCount,
                    NonOfflineCount,
                    RecordedAt
                )
                VALUES (?, ?, ?, ?, ?, ?)
                """,
                (
                    server_id,
                    server_name,
                    channel_count,
                    member_count,
                    non_offline_count,
                    now
                )
            )

        # after doing the thing, close the connections
        conn.commit()
        cursor.close()
        conn.close()

        print(f"Database updated for {server_name}")

    except Exception as e:
        print(f"an error happened, {e}")


async def periodic_server_update():
    """Every time update_interval_minutes passes, update."""
    await bot.wait_until_ready()
    while not bot.is_closed():
        guild = bot.get_guild(target_server_id)
        await asyncio.sleep(update_interval_minutes * 60)  # delay in mins
        # if the guild with ID of target_server_id exists, update the db.
        if guild:
            channel_count = len(guild.channels)
            member_count = guild.member_count
            non_offline_count = sum(
                1
                for member in guild.members
                if member.status != discord.Status.offline
            )

            update_server_stats(
                str(guild.id),
                guild.name,
                channel_count,
                member_count,
                non_offline_count
            )

            print(f"Periodic DB update for server {guild.name}.")
        else:
            print(
                f"Could not find guild with ID {target_server_id} "
                "during periodic update."
            )


@bot.event
async def on_ready():
    """Run when bot online."""
    print(f"✅ Bot is online as {bot.user}")
    try:
        synced = await bot.tree.sync()  # Sync slash commands globally
        print(f"✅ Synced {len(synced)} command(s)")
    except Exception as e:
        print(f"⚠️ Error syncing commands: {e}")

    # update server info
    guild = bot.get_guild(target_server_id)
    if guild:
        channel_count = len(guild.channels)
        member_count = guild.member_count
        non_offline_count = sum(
            1 for member in guild.members
            if member.status != discord.Status.offline)
        update_server_stats(
            str(guild.id),
            guild.name,
            channel_count,
            member_count,
            non_offline_count
        )
        print(f"Updated DB for server {guild.name} on startup.")
    else:
        print(f"Could not find guild with ID {target_server_id}")
    bot.loop.create_task(periodic_server_update())


@bot.tree.command(name="username", description="Get your Discord username")
async def username(interaction: discord.Interaction):
    """Send username in chat (test command)."""
    user_name = str(interaction.user)
    await interaction.response.send_message(f"Your username is: {user_name}")
    print(f"User requested username: {user_name}")


@bot.tree.command(name="serverstats", description="Get server stats")
async def serverstats(interaction: discord.Interaction):
    """Get server stats and update DB."""
    guild = interaction.guild
    # Get channel count
    channel_count = len(guild.channels)
    # Get total member count
    member_count = guild.member_count
    # Get non-offline member count
    non_offline_count = sum(
        1 for member in guild.members
        if member.status != discord.Status.offline)
    # Send reply
    await interaction.response.send_message(
        f"📊 **Server Stats:**\n"
        f"Channels: {channel_count}\n"
        f"Members: {member_count}\n"
        f"Online/Idle/DND: {non_offline_count}"
    )

    # Also print to terminal
    print(
        f"[Server Stats] Channels: {channel_count}, "
        f"Members: {member_count}, "
        f"Non-offline: {non_offline_count}"
    )
    if interaction.user.id == 701922881717928036:
        update_server_stats(
            str(guild.id),
            guild.name,
            channel_count,
            member_count,
            non_offline_count
        )

token = os.getenv("DISCORD_BOT_TOKEN")
bot.run(token)
