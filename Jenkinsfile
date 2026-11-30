pipeline {
    agent any

    environment {
        IMAGE_NAME = 'neshaolivia/ruangkita-app'
        DOCKER_CREDS_ID = 'dockerhub-app-ruangkita'
        HEALTH_URL = 'http://localhost:8000/health'
        PREV_TAG_FILE = '.last_good_tag'
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
                script {
                    env.SHORT_SHA = bat(
                        script: '@git rev-parse --short HEAD',
                        returnStdout: true
                    ).trim()
                    env.IMAGE_TAG = "${env.BUILD_NUMBER}-${env.SHORT_SHA}"
                }
            }
        }

        stage('Test') {
            steps {
                bat """
                    docker build --platform linux/amd64 --no-cache --target test -t %IMAGE_NAME%:test .
                    for /f "tokens=1,* delims==" %%A in ('findstr /b "APP_KEY=" .env') do set "APP_KEY=%%B"
                    docker run --rm --platform linux/amd64 -e APP_KEY="%APP_KEY%" %IMAGE_NAME%:test
                """
            }
        }

        stage('Build Image') {
            steps {
                bat """
                    docker build --platform linux/amd64 --no-cache -t %IMAGE_NAME%:%IMAGE_TAG% -t %IMAGE_NAME%:latest .
                """
            }
        }

        stage('Push Image') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: "${DOCKER_CREDS_ID}",
                    usernameVariable: 'DH_USER',
                    passwordVariable: 'DH_PASS'
                )]) {
                    bat """
                        echo %DH_PASS% | docker login -u %DH_USER% --password-stdin
                        docker push %IMAGE_NAME%:%IMAGE_TAG%
                        docker push %IMAGE_NAME%:latest
                    """
                }
            }
        }

        stage('Deploy') {
            steps {
                bat """
                    if not exist .env copy .env.example .env
                    docker compose down
                    docker compose pull
                    docker compose up -d
                """
            }
        }

        stage('Smoke Test') {
            steps {
                bat """
                    docker compose exec -T app php artisan migrate --force
                """
                powershell """
                    Start-Sleep -Seconds 15
                    \$maxRetry = 10
                    \$ok = \$false
                    for (\$i = 1; \$i -le \$maxRetry; \$i++) {
                        try {
                            \$res = Invoke-WebRequest -Uri '${HEALTH_URL}' -UseBasicParsing -TimeoutSec 5
                            if (\$res.StatusCode -eq 200) {
                                Write-Host "Smoke test sukses pada percobaan ke-\$i (HTTP 200)"
                                \$ok = \$true
                                break
                            }
                        } catch {
                            Start-Sleep -Seconds 3
                        }
                    }
                    if (-not \$ok) {
                        throw "Smoke test ke ${HEALTH_URL} gagal!"
                    }
                """
                bat """
                    echo %IMAGE_TAG% > %PREV_TAG_FILE%
                """
            }
        }
    }

    post {
        success {
            echo "Pipeline Sukses: Aplikasi berhasil di-deploy otomatis (Tag: ${env.IMAGE_TAG})."
        }
        failure {
            echo "Pipeline Gagal: Menjalankan rollback otomatis ke image stabil sebelumnya..."
            powershell """
                if (Test-Path '${PREV_TAG_FILE}') {
                    \$prevTag = (Get-Content '${PREV_TAG_FILE}' -Raw).Trim()
                    if (-not [string]::IsNullOrWhiteSpace(\$prevTag)) {
                        Write-Host "Rollback ke tag: \$prevTag"
                        docker tag "${env.IMAGE_NAME}:\$prevTag" "${env.IMAGE_NAME}:latest"
                        docker compose up -d
                    } else {
                        Write-Host "File ${PREV_TAG_FILE} kosong, melewati rollback."
                    }
                } else {
                    Write-Host "Belum ada ${PREV_TAG_FILE} sebelumnya, melewati rollback."
                }
            """
        }
        always {
            bat "docker logout"
        }
    }
}