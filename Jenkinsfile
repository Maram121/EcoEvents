pipeline {
    agent any

    tools {
        git 'Default'
    }

    environment {
        SONARQUBE = 'SonarQube'
    }

    stages {
        stage('Clone') {
            steps {
                git branch: 'feature/CRUD_UPDATE',
                    url: 'https://github.com/siwar224/ecoevents.git',
                    credentialsId: 'siwar'
            }
        }

        stage('Install PHP Dependencies') {
            steps { sh 'composer install --no-interaction --prefer-dist' }
        }

        stage('Install Frontend Dependencies') {
            steps { sh 'npm install' }
        }

        stage('Build Frontend Assets') {
            steps { sh 'npm run build' }
        }

        stage('Run Tests') {
            steps {
                sh 'mkdir -p storage/test-results'
                sh 'vendor/bin/pest --log-junit=storage/test-results/pest.xml'
            }
        }

        stage('Publish Test Report') {
            steps { junit 'storage/test-results/pest.xml' }
        }

        // Analyse SonarQube
        stage('SonarQube Analysis') {
            steps {
                withSonarQubeEnv('SonarQube') {
                    // Le plugin télécharge et lance le scanner automatiquement
                    sh "sonar-scanner \
                        -Dsonar.projectKey=ecoevents \
                        -Dsonar.sources=."
                }
            }
        }

        // Optionnel : bloquer le pipeline si le Quality Gate échoue
        stage('Quality Gate') {
            steps {
                timeout(time: 1, unit: 'MINUTES') {
                    waitForQualityGate abortPipeline: true
                }
            }
        }
    }

    post {
        success { echo '✅ Pipeline completed successfully!' }
        failure { echo '❌ Pipeline failed.' }
    }
}
