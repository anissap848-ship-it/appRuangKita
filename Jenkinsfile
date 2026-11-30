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
                bat 'docker build --platform linux/amd64 --no-cache --target test -t %IMAGE_NAME%:test .'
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
                bat 'docker push %IMAGE_NAME%:%IMAGE_TAG%'
                bat 'docker push %IMAGE_NAME%:latest'
            }
        }
        stage('Deploy') {
            steps {
                // Membuat file .env dari Credentials Jenkins (ruangkita-env-file)
                withCredentials([file(credentialsId: 'ruangkita-env-file', variable: 'ENV_FILE')]) {
                    bat 'copy %ENV_FILE% .env'
                }
                bat 'docker compose down'
                bat 'docker compose up -d'
            }
        }
        stage('Smoke Test') {
            steps {
                // Ganti timeout dengan PowerShell sleep
                bat 'powershell -Command "Start-Sleep -Seconds 20"'

                // Jalankan migrasi
                bat 'docker compose exec -T app php artisan migrate --force'

                // Tes kesehatan aplikasi via Nginx di port 8080
                bat 'curl -fsS http://localhost:8080/health'
            }
        }
    }
    post {
        success { echo 'Pipeline Sukses!' }
        failure { echo 'Pipeline Gagal.' }
    }
}
