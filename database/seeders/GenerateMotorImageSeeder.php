<?php
// Generate a sample motorcycle image using base64
$image = 'iVBORw0KGgoAAAANSUhEUgAAA...' // Base64 image string would be here
file_put_contents(public_path('images/motor-hero.png'), base64_decode($image));