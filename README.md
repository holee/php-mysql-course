# ការសរសេរកម្មវិធីវេប ដោយ PHP និង MySQL

វគ្គសិក្សាថ្នាក់បរិញ្ញាបត្រជាភាសាខ្មែរ មាន ១៥ មេរៀន។ គេហទំព័រនេះជា HTML សុទ្ធ មិនត្រូវការ build ទេ។

## បង្ហោះលើ GitHub Pages

1. បង្កើត repository ថ្មីលើ GitHub ឧទាហរណ៍ `php-mysql-course`។
2. ក្នុងថតនេះ វាយ៖

   ```bash
   git init -b main
   git add .
   git commit -m "Add course website"
   git remote add origin https://github.com/USERNAME/php-mysql-course.git
   git push -u origin main
   ```

3. លើ GitHub បើក **Settings → Pages**។ ត្រង់ Source ជ្រើស **Deploy from a branch** រួច branch `main` ថត `/ (root)` ហើយចុច Save។
4. បន្ទាប់ពីពីរបីនាទី គេហទំព័រនៅ `https://USERNAME.github.io/php-mysql-course/`។

ជំនួស `USERNAME` ដោយឈ្មោះគណនីរបស់អ្នក។

## រចនាសម្ព័ន្ធ

| ថត ឬឯកសារ | ខ្លឹមសារ |
|---|---|
| `index.html` | ទំព័រដើម |
| `syllabus.html` | មាតិកាមុខវិជ្ជា |
| `lessons/` | មេរៀនទាំង ១៥ |
| `code/` | កូដគំរូតាមមេរៀន |
| `downloads/` | សៀវភៅមេរៀនជា Word និង PDF |
| `assets/` | CSS, JavaScript និងពុម្ពអក្សរ |

GitHub Pages បង្ហាញតែឯកសារឋិតិវន្ត។ វាមិនដំណើរការ PHP ទេ។ កូដក្នុង `code/` ត្រូវដំណើរការលើកុំព្យូទ័ររបស់អ្នក។

## ដំណើរការកូដគំរូ

តម្រូវការ៖ PHP 8.3 ឡើងទៅ, MySQL 8 និង Composer។ មេរៀនទី ១០ និងទី ១៤ ត្រូវវាយ `composer install` ជាមុន។

ពុម្ពអក្សរ Battambang និង Moul ប្រើក្រោមអាជ្ញាបណ្ណ SIL Open Font License (មើល `assets/fonts/`)។
