#!/usr/bin/env bash
# Helper script to run FFmpeg template from VIDEO.md
set -euo pipefail

echo "This script is a helper. Edit INPUT_* filenames and PARTICLES.mov before running."

if ! command -v ffmpeg >/dev/null 2>&1; then
  echo "ffmpeg not found. Install ffmpeg and retry." >&2
  exit 1
fi

echo "Run the FFmpeg command from VIDEO.md with your filenames substituted."
