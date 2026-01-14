<?php
// Bootstrap Laravel app through the public front controller so it runs inside a Vercel Function.
// This keeps your existing Laravel structure intact while exposing a single function entry.
require_once __DIR__ . '/../public/index.php';
