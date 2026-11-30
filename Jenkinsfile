pipeline {
    agent any

    environment {
        DOCKERHUB_REPO = 'neshaolivia/ruangkita-app'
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
                    docker build --target test -t ruangkita-test:${env.IMAGE_TAG} .
                    docker run --rm ruangkita-test:${env.IMAGE_TAG}
                """
            }
        }

        stage('Build Image') {
            steps {
                bat """
                    docker build --target final -t %DOCKERHUB_REPO%:%IMAGE_TAG% -t %DOCKERHUB_REPO%:latest .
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
                        docker push %DOCKERHUB_REPO%:%IMAGE_TAG%
                        docker push %DOCKERHUB_REPO%:latest
                    """
                }
            }
        }

        stage('Deploy') {
            steps {
                bat """
                    if not exist .env copy .env.example .env
                    docker compose pull
                    docker compose up -d
                """
            }
        }

        stage('Smoke Test') {
            steps {
                powershell """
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
            echo "Pipeline RuangKita SUKSES (Build #${env.BUILD_NUMBER}, Tag: ${env.IMAGE_TAG})."
        }
        failure {
            echo "Pipeline RuangKita GAGAL! Menjalankan rollback otomatis ke image stabil sebelumnya..."
            powershell """
                if (Test-Path '${PREV_TAG_FILE}') {
                    \$prevTag = (Get-Content '${PREV_TAG_FILE}' -Raw).Trim()
                    if (-not [string]::IsNullOrWhiteSpace(\$prevTag)) {
                        Write-Host "Rollback ke tag: \$prevTag"
                        docker tag "${env.DOCKERHUB_REPO}:\$prevTag" "${env.DOCKERHUB_REPO}:latest"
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