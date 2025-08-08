# Endless Radio Music Player

A web-based HTML music player that automatically enqueues and plays music files from its directory, creating an endless playlist experience similar to a radio station.

## Features

- **Live Playlist:** Automatically detects and enqueues new music files in real time.
- **Endless Playback:** Plays tracks in sequence and loops the playlist, updating as new files appear.
- **Visualizer:** Audio visualizer for a dynamic listening experience.
- **AJAX Integration:** Uses jQuery to fetch the latest playlist from a PHP backend.
- **Easy Deployment:** Just serve the folder with PHP and open in your browser.
- **Sync Script:** Includes a Bash script to periodically sync new audio files from a remote or network source.

## How It Works

1. **Serving the Player**
   - Launch a PHP server in the project directory:
     ```sh
     php -S localhost:8000
     ```
   - Open `http://localhost:8000/player.html` in your browser.

2. **Automatic Playlist Updates**
   - The frontend (`player.html`) uses AJAX to call [`playlist.php`](rock_playlist/playlist.php), which scans the folder for new music files (`.mp3`, `.ogg`, `.flac`, etc.).
   - New files are added to the playlist and played automatically, creating a seamless, endless radio effect.

3. **Syncing New Music**
   - Use the provided Bash script [`sync_music.sh`](sync_music.sh) to periodically sync new audio files (e.g., from Comfy UI or N8N-generated outputs) into the player’s folder.
   - The script uses `rsync` to copy files from a source directory to the local media folder at regular intervals.

## Example Workflow

- An AI model (e.g., ACE text audio model via N8N) generates new music files to a network share.
- [`sync_music.sh`](sync_music.sh) runs in the background, syncing these files into the player’s folder.
- The web player detects new files and adds them to the playlist, playing them automatically.

## Requirements

- PHP (for serving the folder and running `playlist.php`)
- Bash (for running the sync script)
- `rsync` (used by the sync script)
- Modern web browser

## Usage

1. Start the PHP server:
   ```sh
   php -S localhost:8000
   ```
2. (Optional) Start the sync script in another terminal:
   ```sh
   bash sync_music.sh
   ```
3. Open `http://localhost:8000/player.html` in your browser and enjoy endless music!

## File Structure

- `player.html` – The web-based music player UI.
- `playlist.php` – Backend script to scan and return the current playlist as JSON.
- `sync_music.sh` – Bash script to sync new music files into the player’s folder.
- `*.mp3` – Music files (auto-synced and played).

## License

MIT License (or specify your preferred license)