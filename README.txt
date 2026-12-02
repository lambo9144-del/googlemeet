GOOGLE MEET-STYLE VIDEO CONFERENCING APP
========================================

Requirements
- PHP 8.0+
- Apache with PHP enabled
- Browser with WebRTC support
- HTTPS for camera/microphone access online (localhost is treated as secure by modern browsers)

Install on XAMPP (Mac)
1. Extract the GoogleMeet folder into:
   /Applications/XAMPP/xamppfiles/htdocs/
2. Start Apache in XAMPP.
3. Open:
   http://localhost/GoogleMeet/
4. Allow camera and microphone permissions.

Install on Windows
1. Extract GoogleMeet into C:\xampp\htdocs\
2. Start Apache.
3. Open http://localhost/GoogleMeet/

cPanel
1. Upload the GoogleMeet folder into public_html.
2. Ensure data/rooms is writable by PHP (typically 755 or 775 depending on host).
3. Use an HTTPS URL.

Important WebRTC notes
- This project uses PHP JSON polling signaling and a peer-to-peer mesh.
- STUN servers are configured. Some NAT/firewall combinations require a TURN relay server for reliable connectivity; TURN is not included because the specification prohibits external conferencing services and does not provide TURN credentials.
- Shared hosting must allow concurrent PHP requests and file locking.
- Browser autoplay policies may require the user to interact with the page before remote audio plays.
- Captions depend on browser SpeechRecognition support.
- Recording currently records the local camera/microphone stream (or active local stream), not a server-side mixed conference.
- The app is an implementation starter based on the supplied scope, not a certified Google Meet clone. Test with two separate browsers/devices and verify host-specific WebRTC behavior.

Storage
Room data is stored as JSON in data/rooms. No MySQL or login system is used.
