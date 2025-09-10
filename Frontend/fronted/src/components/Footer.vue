<template>
    <footer class="footer">
      <p>&copy; 2025 Oriental Carpets. All rights reserved.</p>
      <div class="footer-links">
        <RouterLink to="/privacy">Privacy Policy</RouterLink>
        <RouterLink to="/terms">Terms of Service</RouterLink>
      </div>
    </footer>
  </template>
  
  <script setup>
  import { RouterLink } from 'vue-router'
  </script>
  
  <style scoped>
  .footer {
    padding: 1rem 2rem;
    background-color: #f8f8f8;
    border-top: 1px solid #ddd;
    text-align: center;
    position: relative;
    z-index: 99;
  }
  
  .footer-links {
    margin-top: 0.5rem;
    display: flex;
    justify-content: center;
    gap: 1rem;
  }
  
  .footer-links a {
    text-decoration: none;
    color: #333;
  }
  
  .footer-links a:hover {
    text-decoration: underline;
  }
  </style>