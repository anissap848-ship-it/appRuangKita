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
                sh 'docker build --platform linux/amd64 --no-cache --target test -t $IMAGE_NAME:test .'
                
                // JALANKAN CONTAINER DENGAN ENVIRONMENT VARIABEL AGAR LARAVEL BISA TEST
                sh '''
                    docker run --rm --platform linux/amd64 \
                    -e APP_ENV=testing \
                    -e APP_KEY=base64:3Jk0M2QxN2E0M2Y3ZDRiNTVjN2E4ZjlkM2Y0ZDRiN2E= \
                    -e DB_CONNECTION=sqlite \
                    -e DB_DATABASE=:memory: \
                    $IMAGE_NAME:test
                '''
            }
        }
        stage('Build Image') {
            steps {
                sh 'docker build --platform linux/amd64 --no-cache -t $IMAGE_NAME:$IMAGE_TAG -t $IMAGE_NAME:latest .'
            }
        }
        stage('Push Image') {
            steps {
                withCredentials([usernamePassword(credentialsId: 'dockerhub-credentials', usernameVariable: 'USER', passwordVariable: 'PASS')]) {
                    sh 'echo $PASS | docker login -u $USER --password-stdin'
                    sh 'docker push $IMAGE_NAME:$IMAGE_TAG'
                    sh 'docker push $IMAGE_NAME:latest'
                }
            }
        }
        stage('Deploy') {
            steps {
                sh 'docker compose down || true'
                sh 'docker compose up -d'
            }
        }
        stage('Smoke Test') {
            steps {
                sh 'sleep 15'
                sh 'docker compose exec -T app php artisan migrate --force || true'
                sh 'curl -fsS http://localhost:8080/health || exit 1'
            }
        }
    }
    post {
        success { echo 'Pipeline Sukses: Aplikasi berhasil di-deploy otomatis.' }
        failure { echo 'Pipeline Gagal: Cek log di atas.' }
    }
}