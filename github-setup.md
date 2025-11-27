# Setup GitHub untuk Project SPMB

## Langkah 1: Buat Personal Access Token
1. Buka: https://github.com/settings/tokens
2. Klik "Generate new token (classic)"
3. Pilih scope: `repo` (full control)
4. Copy token yang dihasilkan

## Langkah 2: Login dengan Token
Jalankan command berikut dan masukkan token sebagai password:

```bash
git push https://YOUR_TOKEN@github.com/ujikomzy-coder/spmb-final-byzii.git main
```

## Langkah 3: Atau Setup Credential
```bash
git config --global user.name "ujikomzy-coder"
git config --global user.email "EMAIL_ANDA"
git push origin main
```

## Alternatif: Clone dengan Token
```bash
git clone https://YOUR_TOKEN@github.com/ujikomzy-coder/spmb-final-byzii.git
```