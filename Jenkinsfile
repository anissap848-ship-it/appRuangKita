pipeline {
    agent any
    options {
        disableConcurrentBuilds()
    }
    environment {
        IMAGE_NAME = 'neshaolivia/ruangkita-app'
        IMAGE_TAG  = "${env.BUILD_NUMBER}"
    }
    stages {
        stage('Checkout') {
            steps { checkout scm }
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
                script {
                    // 1. Catat tag yang sedang berjalan SEBELUM deploy
                    env.PREV_TAG = ''
                    def img = bat(
                        script: '@docker inspect --format="{{.Config.Image}}" appruangkita-app-1 2>nul',
                        returnStdout: true
                    ).trim()
                    if (img.contains(':')) {
                        def tag = img.tokenize(':').last()
                        if (tag != 'latest') { env.PREV_TAG = tag }
                    }
                    echo "Tag lama (sedang berjalan): '${env.PREV_TAG}'"
                }

                // 2. Siapkan .env lalu deploy tag baru
                withCredentials([file(credentialsId: 'ruangkita-env-file', variable: 'ENV_FILE')]) {
                    bat 'copy /Y %ENV_FILE% .env'
                }
                withEnv(["APP_TAG=${env.IMAGE_TAG}"]) {
                    bat 'docker compose down'
                    bat 'docker compose up -d'
                }
            }
        }

        stage('Smoke Test') {
            steps {
                retry(6) {
                    sleep time: 10, unit: 'SECONDS'
                    bat 'docker compose exec -T web wget -qO- http://127.0.0.1/health'
                }
            }
        }
    }

    post {
        success {
            echo "Pipeline sukses: aplikasi berjalan di tag ${env.IMAGE_TAG}"
        }
        failure {
            script {
                if (env.PREV_TAG) {
                    echo "ROLLBACK: kembali ke tag ${env.PREV_TAG}"
                    withEnv(["APP_TAG=${env.PREV_TAG}"]) {
                        bat 'docker compose down'
                        bat 'docker compose up -d'
                    }
                    sleep time: 20, unit: 'SECONDS'
                    bat 'docker compose exec -T web wget -qO- http://127.0.0.1/health'
                    echo "Rollback berhasil, aplikasi kembali ke ${env.PREV_TAG}"
                } else {
                    echo 'Rollback dilewati: tidak ada tag lama yang bisa dikembalikan.'
                }
            }
        }
    }
}
