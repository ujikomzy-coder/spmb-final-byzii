#!/bin/bash

# Script untuk menghubungkan project ke GitHub repository baru
# Ganti YOUR_USERNAME dengan username GitHub Anda
# Ganti YOUR_REPOSITORY dengan nama repository yang Anda buat

echo "Menambahkan remote origin..."
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git

echo "Mengecek branch..."
git branch -M main

echo "Melakukan push ke GitHub..."
git push -u origin main

echo "Setup selesai! Project berhasil terhubung ke GitHub."