pipeline {
    agent any
    environment {
        IMAGE_NAME = 'neshaolivia/ruangkita-app'
        IMAGE_TAG = "${env.BUILD_NUMBER}"
    }
    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }
        stage('Test') {
            steps {
                // Ganti sh menjadi bat
                bat 'docker build --platform linux/amd64 --no-cache --target test -t %IMAGE_NAME%:test .'

                // Gunakan ^ untuk lanjut baris di Windows batch
                bat '''
                    docker run --rm --platform linux/amd64 ^
                    -e APP_ENV=testing ^
                    -e APP_KEY=base64:3Jk0M2QxN2E0M2Y3ZDRiNTVjN2E4ZjlkM2Y0ZDRiN2E= ^
                    -e DB_CONNECTION=sqlite ^
                    -e DB_DATABASE=:memory: ^
                    %IMAGE_NAME%:test
                '''
            }
        }
        stage('Build Image') {
            steps {
                bat 'docker build --platform linux/amd64 --no-cache -t %IMAGE_NAME%:%IMAGE_TAG% -t %IMAGE_NAME%:latest .'
            }
        }
        stage('Push Image') {
            steps {
                withCredentials([usernamePassword(credentialsId: 'dockerhub-credentials', usernameVariable: 'USER', passwordVariable: 'PASS')]) {
                    // Menggunakan echo %PASS% | docker login... untuk Windows
                    bat 'echo %PASS% | docker login -u %USER% --password-stdin'
                    bat 'docker push %IMAGE_NAME%:%IMAGE_TAG%'
                    bat 'docker push %IMAGE_NAME%:latest'
                }
            }
        }
        stage('Deploy') {
            steps {
                bat 'docker compose down'
                bat 'docker compose up -d'
            }
        }
        stage('Smoke Test') {
            steps {
                bat 'timeout /t 15 /nobreak'
                bat 'docker compose exec -T app php artisan migrate --force'
                bat 'curl -fsS http://localhost:8080/health'
            }
        }
    }
    post {
        success { echo 'Pipeline Sukses: Aplikasi berhasil di-deploy otomatis.' }
        failure { echo 'Pipeline Gagal: Cek log di atas.' }
    }
}
