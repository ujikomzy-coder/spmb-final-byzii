#!/bin/bash

echo "Mengatur remote ke fork Anda..."
git remote set-url origin https://github.com/immanuell18/spmb-final-byzii.git

echo "Melakukan push ke fork..."
git push -u origin main

echo "Selesai! Project berhasil di-push ke fork Anda."
echo "Buka: https://github.com/immanuell18/spmb-final-byzii"