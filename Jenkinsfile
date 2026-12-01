pipeline {
    agent any
    environment {
        IMAGE_NAME = 'neshaolivia/ruangkita-app'
        IMAGE_TAG = "${env.BUILD_NUMBER}"
        PREV_TAG = ''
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
                // 1. Catat tag image yang sedang berjalan SEBELUM deploy baru
                script {
                    def currentRunningImage = bat(script: 'docker inspect --format="{{.Config.Image}}" appruangkita-app-1', returnStdout: true).trim()
                    if (currentRunningImage.contains(":")) {
                        // Ambil tag-nya saja (contoh: neshaolivia/ruangkita-app:20 -> 20)
                        env.PREV_TAG = currentRunningImage.split(':')[1]
                    } else {
                        env.PREV_TAG = 'latest'
                    }
                }

                // 2. Siapkan .env dan deploy versi baru
                withCredentials([file(credentialsId: 'ruangkita-env-file', variable: 'ENV_FILE')]) {bat 'copy %ENV_FILE% .env'
                }
                bat 'docker compose down'
                bat 'docker compose up -d'
            }
        }

        stage('Smoke Test') {
            steps {
                // 3. Tes kesehatan aplikasi dari dalam Docker
                bat 'powershell -Command "Start-Sleep -Seconds 15"'
                bat 'docker compose exec -T app curl -fsS http://web:80/health'
            }
        }
    }

    post {
        success {
            echo 'Pipeline Sukses: Aplikasi berhasil di-deploy.'
        }
        failure {
            // 4. ROLLBACK: Jika pipeline gagal (misal Smoke Test merah)
            echo "Pipeline Gagal! Memulai Rollback ke tag sebelumnya: ${env.PREV_TAG}"
            script {
                if (env.PREV_TAG != '' && env.PREV_TAG != 'null') {
                    // Timpa image latest dengan image lama, lalu nyalakan ulang
                    bat "docker pull %IMAGE_NAME%:${env.PREV_TAG}"
                    bat "docker tag %IMAGE_NAME%:${env.PREV_TAG} %IMAGE_NAME%:latest"
                    bat 'docker compose down'
                    bat 'docker compose up -d'
                    echo 'Rollback berhasil diselesaikan.'
                } else {
                    echo 'Tidak ada tag sebelumnya untuk di-rollback.'
                }
            }
        }
    }
}
