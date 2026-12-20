
pipeline {
    agent any

    environment {
        NEXUS_URL = 'http://nexus:8081/repository/laravel-releases'
    }

    stages {

        stage('1 - Recuperation du projet') {
            steps {
                git branch: 'main',
                    url: 'https://github.com/rosely6/Demoprojet.git'
            }
        }

        stage('2 - Installation des dependances') {
            steps {
                sh '''
                    composer install \
                        --no-interaction \
                        --prefer-dist \
                        --no-progress
                '''
            }
        }

        stage('3 - Tests Laravel') {
            steps {
                sh '''
                    export APP_KEY="base64:$(php -r "echo base64_encode(random_bytes(32));")"
                    php artisan test
                '''
            }
        }

        stage('4 - Analyse du code avec SonarQube') {
            steps {
                script {
                    def scannerHome = tool 'SonarScanner'

                    withSonarQubeEnv('sonarqube') {
                        sh "${scannerHome}/bin/sonar-scanner"
                    }
                }
            }
        }

        stage('5 - Verification du Quality Gate') {
            steps {
                timeout(time: 5, unit: 'MINUTES') {
                    waitForQualityGate abortPipeline: true
                }
            }
        }

        stage('6 - Creation de l artefact') {
            steps {
                sh '''
                    tar \
                        --exclude=.git \
                        --exclude=node_modules \
                        --exclude=.env \
                        --exclude=.scannerwork \
                        -czf /tmp/Demoprojet-${BUILD_NUMBER}.tar.gz .
                '''
            }
        }

        stage('7 - Publication dans Nexus') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: 'nexus-creds',
                    usernameVariable: 'NEXUS_USER',
                    passwordVariable: 'NEXUS_PASS'
                )]) {
                    sh '''
                        curl --fail --show-error \
                            --user "$NEXUS_USER:$NEXUS_PASS" \
                            --upload-file "/tmp/Demoprojet-${BUILD_NUMBER}.tar.gz" \
                            "$NEXUS_URL/Demoprojet-${BUILD_NUMBER}.tar.gz"
                    '''
                }
            }
        }
    }

    post {
        success {
            echo 'Pipeline CI/CD execute avec succes !'
        }

        failure {
            echo 'Echec du pipeline. Consultez les logs Jenkins.'
        }
    }
}
