<?php
/**
 * Generate a screenshot for the theme
 *
 * @package Bhartiya_Krishi_Foundation
 */

// Set the content type to SVG
header('Content-Type: image/svg+xml');

// Output an SVG image that represents the theme
echo '<?xml version="1.0" encoding="UTF-8" standalone="no"?>
<svg width="1200" height="900" viewBox="0 0 1200 900" xmlns="http://www.w3.org/2000/svg">
  <!-- Background -->
  <rect width="1200" height="900" fill="#f5f5f5"/>
  
  <!-- Header -->
  <rect x="0" y="0" width="1200" height="80" fill="#4a7c59"/>
  
  <!-- Logo -->
  <rect x="50" y="20" width="40" height="40" fill="#8b5a2b"/>
  <text x="100" y="45" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="#ffffff">Bhartiya Krishi Foundation</text>
  
  <!-- Navigation -->
  <rect x="500" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  <rect x="580" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  <rect x="660" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  <rect x="740" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  <rect x="820" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  <rect x="900" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  <rect x="980" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  <rect x="1060" y="30" width="60" height="20" fill="#ffffff" opacity="0.8" rx="5" ry="5"/>
  
  <!-- Hero Section -->
  <rect x="0" y="80" width="1200" height="400" fill="#8b5a2b" opacity="0.8"/>
  
  <!-- Hero Image Overlay -->
  <rect x="0" y="80" width="1200" height="400" fill="url(#grain)" opacity="0.2"/>
  
  <!-- Hero Text -->
  <text x="600" y="230" font-family="Arial, sans-serif" font-size="48" font-weight="bold" fill="#ffffff" text-anchor="middle">Supporting Indian Farmers</text>
  <text x="600" y="290" font-family="Arial, sans-serif" font-size="24" fill="#ffffff" text-anchor="middle">Delivering government schemes directly to farmers</text>
  
  <!-- CTA Button -->
  <rect x="500" y="330" width="200" height="50" fill="#4a7c59" rx="5" ry="5"/>
  <text x="600" y="363" font-family="Arial, sans-serif" font-size="20" fill="#ffffff" text-anchor="middle">Donate Now</text>
  
  <!-- Features Section -->
  <rect x="0" y="480" width="1200" height="300" fill="#ffffff"/>
  
  <!-- Feature 1 -->
  <rect x="100" y="530" width="250" height="200" fill="#f0f0f0" rx="5" ry="5"/>
  <circle cx="225" cy="580" r="30" fill="#4a7c59"/>
  <text x="225" y="640" font-family="Arial, sans-serif" font-size="18" font-weight="bold" fill="#333333" text-anchor="middle">Government Schemes</text>
  <rect x="150" y="660" width="150" height="10" fill="#e0e0e0" rx="5" ry="5"/>
  <rect x="150" y="680" width="150" height="10" fill="#e0e0e0" rx="5" ry="5"/>
  
  <!-- Feature 2 -->
  <rect x="400" y="530" width="250" height="200" fill="#f0f0f0" rx="5" ry="5"/>
  <circle cx="525" cy="580" r="30" fill="#4a7c59"/>
  <text x="525" y="640" font-family="Arial, sans-serif" font-size="18" font-weight="bold" fill="#333333" text-anchor="middle">Farmer Education</text>
  <rect x="450" y="660" width="150" height="10" fill="#e0e0e0" rx="5" ry="5"/>
  <rect x="450" y="680" width="150" height="10" fill="#e0e0e0" rx="5" ry="5"/>
  
  <!-- Feature 3 -->
  <rect x="700" y="530" width="250" height="200" fill="#f0f0f0" rx="5" ry="5"/>
  <circle cx="825" cy="580" r="30" fill="#4a7c59"/>
  <text x="825" y="640" font-family="Arial, sans-serif" font-size="18" font-weight="bold" fill="#333333" text-anchor="middle">Disaster Relief</text>
  <rect x="750" y="660" width="150" height="10" fill="#e0e0e0" rx="5" ry="5"/>
  <rect x="750" y="680" width="150" height="10" fill="#e0e0e0" rx="5" ry="5"/>
  
  <!-- Footer -->
  <rect x="0" y="780" width="1200" height="120" fill="#4a7c59"/>
  
  <!-- Footer Columns -->
  <rect x="100" y="800" width="200" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="100" y="820" width="150" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="100" y="840" width="180" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  
  <rect x="350" y="800" width="200" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="350" y="820" width="150" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="350" y="840" width="180" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  
  <rect x="600" y="800" width="200" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="600" y="820" width="150" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="600" y="840" width="180" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  
  <rect x="850" y="800" width="200" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="850" y="820" width="150" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  <rect x="850" y="840" width="180" height="10" fill="#ffffff" opacity="0.5" rx="5" ry="5"/>
  
  <!-- Copyright -->
  <text x="600" y="880" font-family="Arial, sans-serif" font-size="14" fill="#ffffff" text-anchor="middle">© 2023 Bhartiya Krishi Foundation. All Rights Reserved.</text>
  
  <!-- Patterns -->
  <defs>
    <pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse">
      <rect width="100" height="100" fill="#8b5a2b"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="10" y="10"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="30" y="20"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="50" y="30"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="70" y="40"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="90" y="50"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="20" y="60"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="40" y="70"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="60" y="80"/>
      <rect width="1" height="1" fill="#ffffff" opacity="0.05" x="80" y="90"/>
    </pattern>
  </defs>
</svg>';