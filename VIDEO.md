Green Guard — Hero Video Production Notes

Duration: 10 seconds
Aspect: 16:9 (recommended output: 3840x2160 or 7680x4320 for 8K master)
Style: Luxury, modern, photorealistic, natural lighting, soft transitions

Storyboard (shot list):
- Scene 1 (0:00 - 0:03): Kitchen wide -> slow dolly in toward products on wooden countertop. Leaves gently move in BG. Floating dust particles. Soft morning light.
- Scene 2 (0:03 - 0:05): Close-up hand wash beside sink. Hands lathering with foam, slow water flow, plants in background.
- Scene 3 (0:05 - 0:06): Close-up Fly Killer Spray. Mosquitoes vanish with subtle particle puff; room becomes fresh.
- Scene 4 (0:06 - 0:07): Dish Wash bottle with sparkling dishes, water droplets and lemon slice.
- Scene 5 (0:07 - 0:08): Sanitiser bottle on office desk, clean hands, healthcare vibe.
- Scene 6 (0:08 - 0:09): Full product range display with soft sunlit minimal background.
- Ending (0:09 - 0:10): Logo reveal, headline "Clean Today.\nLive Better Tomorrow." small text "Made in Sri Lanka". Elegant fade out.

Assets:
- Use supplied logo and product images exactly as provided — do not alter labels or packaging.
- Supply high-resolution product photos (ideally 4K+), transparent logo PNG, and any raw renders.
- If available, supply depth maps or extra angles for parallax.

Production notes:
- Natural soft daylight / golden hour lighting.
- Camera: slow dolly/slider moves, smooth easing, shallow depth of field.
- Subtle particle dust and leaf motion (2D/3D particle overlays).
- Color grade: natural greens, whites, warm highlights.
- Avoid any watermark, cartoonish effects, or label changes.

FFmpeg production script (template):
Replace INPUT_* with actual filenames. This is a template for assembling shots and simple camera zooms/pans and overlays. For high-quality commercial results, use a proper NLE (Premiere/Resolve) or 3D compositor.

Example command (Linux/macOS; Windows users can run via WSL or adapt to PowerShell):

    # Create a 10s 4K (3840x2160) slideshow with zoom/pan, particle overlay and final logo reveal
    ffmpeg \
      -y \
      -loop 1 -t 3 -i INPUT_SCENE1.jpg \
      -loop 1 -t 2 -i INPUT_SCENE2.jpg \
      -loop 1 -t 1 -i INPUT_SCENE3.jpg \
      -loop 1 -t 1 -i INPUT_SCENE4.jpg \
      -loop 1 -t 1 -i INPUT_SCENE5.jpg \
      -loop 1 -t 1 -i INPUT_SCENE6.jpg \
      -loop 1 -t 1 -i INPUT_LOGO.png \
      -loop 1 -t 10 -i PARTICLES.mov \ # subtle particle overlay (alpha)
      -filter_complex "
        [0:v]scale=3840:2160,zoompan=z='if(lte(on,1),1.0,zoom+0.0005)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)',setsar=1,trim=duration=3,fade=t=out:st=2.8:d=0.2[v0];
        [1:v]scale=3840:2160,zoompan=z='1.02':d=50,trim=duration=2,fade=t=out:st=1.8:d=0.2[v1];
        [2:v]scale=3840:2160,trim=duration=1,fade=t=out:st=0.9:d=0.1[v2];
        [3:v]scale=3840:2160,trim=duration=1,fade=t=out:st=0.9:d=0.1[v3];
        [4:v]scale=3840:2160,trim=duration=1,fade=t=out:st=0.9:d=0.1[v4];
        [5:v]scale=3840:2160,trim=duration=1,fade=t=out:st=0.9:d=0.1[v5];
        [v0][v1][v2][v3][v4][v5]concat=n=6:v=1:a=0[bg];
        [6:v]scale=1024:1024[logo];
        [bg][7:v]overlay=(W-w)/2:(H-h)/2:enable='between(t,9,10)'[out];
        [out]format=yuv420p[v]
      " -map "[v]" -c:v libx264 -crf 18 -preset slow -profile:v high -level 4.2 -pix_fmt yuv420p \
      -movflags +faststart hero_output_4k.mp4

Notes:
- This FFmpeg template is intentionally simple — use DaVinci Resolve / After Effects for high-end product commercials.
- For 8K master change scale to 7680:4320 and ensure source images are high enough resolution.
