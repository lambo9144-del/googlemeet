<?php
declare(strict_types=1);
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Google Meet</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="home">
<header class="topbar"><a class="brand" href="index.php"><span class="brandmark">▣</span> Meet</a><div id="clock"></div><nav><button class="icon-btn" id="helpBtn" aria-label="Help">?</button><button class="icon-btn" data-open-settings>⚙</button><button class="avatar" id="profileBtn">G</button></nav></header>
<main class="hero-wrap"><section class="hero"><div class="hero-copy"><h1>Video calls and meetings<br>for everyone</h1><p>Connect, collaborate and celebrate from anywhere with Meet.</p>
<div class="actions"><div class="new-wrap"><button class="primary" id="newMeeting">＋ New meeting</button><div class="menu hidden" id="newMenu"><button id="laterMeeting">Create a meeting for later</button><button id="instantMeeting">Start an instant meeting</button></div></div><div class="join-wrap"><input id="meetingCode" placeholder="Enter a code or link" autocomplete="off"><button class="text-btn" id="joinMeeting">Join</button></div></div>
<div class="hint" id="homeMessage">Your meeting is just one click away.</div></div>
<div class="hero-art"><div class="art-window"><div class="art-top"><i></i><i></i><i></i></div><div class="art-people"><div class="person p1">A</div><div class="person p2">M</div><div class="person p3">J</div><div class="person p4">S</div></div><div class="art-controls"><b>●</b><b>▣</b><b>⌕</b><b>•••</b></div></div></div></section>
<section class="promo"><button id="prevSlide" aria-label="Previous">‹</button><div><strong id="slideTitle">Meet from anywhere</strong><p id="slideText">Bring your team together with simple, reliable video meetings.</p><div class="dots" id="slideDots"><span class="active"></span><span></span><span></span></div></div><button id="nextSlide" aria-label="Next">›</button></section></main>
<div class="menu profile-menu hidden" id="profileMenu"><strong id="profileLabel">Google User</strong><input id="displayName" maxlength="40" placeholder="Display name"><button id="saveName">Save name</button></div>
<div class="menu help-menu hidden" id="helpMenu"><button data-shortcuts>Keyboard shortcuts</button><button id="feedbackHelp">Report feedback</button></div>
<div class="modal hidden" id="laterModal"><div class="dialog"><button class="close" data-close-later>×</button><h2>Your meeting is ready</h2><p>Share this link with people you want to meet with.</p><div class="copyline"><input id="createdLink" readonly><button class="primary" id="copyCreated">Copy</button></div><p id="copyStatus" class="hint"></p></div></div>
<div class="modal hidden" id="settingsModal"><div class="dialog settings"><button class="close" data-close-settings>×</button><h2>Settings</h2><div class="tabs"><button class="active" data-tab="audio">Audio</button><button data-tab="video">Video</button><button data-tab="general">General</button></div><section id="settingsContent"></section></div></div>
<script src="assets/js/settings.js"></script><script src="assets/js/app.js"></script></body></html>