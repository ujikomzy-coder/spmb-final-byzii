#!/bin/bash

echo "=== PUSH PROJECT KE GITHUB ==="
echo ""

# Opsi 1: Push dengan Personal Access Token
echo "OPSI 1: Gunakan Personal Access Token"
echo "1. Buat token di: https://github.com/settings/tokens"
echo "2. Jalankan: git push https://TOKEN@github.com/ujikomzy-coder/spmb-final-byzii.git main"
echo ""

# Opsi 2: Push dengan credential
echo "OPSI 2: Setup credential dan push"
echo "git config --global user.name 'ujikomzy-coder'"
echo "git config --global user.email 'EMAIL_ANDA'"
echo "git push origin main"
echo ""

# Opsi 3: Clone ulang dengan akses yang benar
echo "OPSI 3: Clone ulang dengan akses yang benar"
echo "cd .."
echo "git clone https://github.com/ujikomzy-coder/spmb-final-byzii.git spmb-new"
echo "cp -r spmb-bakti-nusantara/* spmb-new/"
echo "cd spmb-new"
echo "git add ."
echo "git commit -m 'Upload project SPMB'"
echo "git push origin main"

echo ""
echo "Pilih salah satu opsi di atas untuk upload project ke GitHub!"