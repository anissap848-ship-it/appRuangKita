
pipeline {
    agent any

    environment {
        IMAGE_NAME = 'neshaolivia/ruangkita'
        IMAGE_TAG = "${env.BUILD_NUMBER}"
        DEPLOYED = 'false'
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
                bat 'docker build --platform linux/amd64 --no-cache -t %IMAGE_NAME%:%IMAGE_TAG% .'
            }
        }

        stage('Push Image') {
            steps {
                bat 'docker push %IMAGE_NAME%:%IMAGE_TAG%'
            }
        }

        stage('Deploy') {
            steps {
                script {
                    def containerId = bat(
                        script: 'docker compose ps -q app',
                        returnStdout: true
                    ).trim()

                    if (containerId) {
                        def oldImage = bat(
                            script: "docker inspect --format=\"{{.Config.Image}}\" ${containerId}",
                            returnStdout: true
                        ).trim()

                        def oldTag = oldImage.tokenize(':').last()

                        writeFile file: '.prev_tag', text: oldTag

                        echo "Tag sebelumnya tersimpan: ${oldTag}"
                    } else {
                        error 'Container lama tidak ditemukan. Rollback tidak dapat disiapkan.'
                    }
                }

                withCredentials([file(credentialsId: 'ruangkita-env-file', variable: 'ENV_FILE')]) {
                    bat 'copy %ENV_FILE% .env'
                }

                bat 'docker compose down'
                bat 'docker compose up -d'

                script {
                    env.DEPLOYED = 'true'
                }
            }
        }

        stage('Smoke Test') {
            steps {
                bat 'powershell -Command "Start-Sleep -Seconds 20"'
                bat 'docker compose exec -T app curl -fsS http://web:80/health'
            }
        }
    }

    post {
        success {
            echo 'Pipeline sukses! Aplikasi berhasil di-deploy.'
        }

        failure {
            script {
                if (env.DEPLOYED == 'true' && fileExists('.prev_tag')) {
                    def oldTag = readFile('.prev_tag').trim()

                    if (oldTag) {
                        echo "========== ROLLBACK =========="
                        echo "ROLLBACK ke tag: ${oldTag}"

                        bat "docker compose down"
                        bat "set APP_TAG=${oldTag} && docker compose up -d"

                        bat 'powershell -Command "Start-Sleep -Seconds 15"'

                        echo "ROLLBACK selesai ke tag ${oldTag}"
                    } else {
                        echo 'Tag sebelumnya kosong.'
                    }
                } else {
                    echo 'Rollback dilewati: Deploy belum berjalan atau tag lama tidak tersedia.'
                }
            }
        }
    }
}
