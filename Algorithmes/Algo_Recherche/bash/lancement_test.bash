# Prépare la base de données de test et insère les jeux d'essai.

echo ""
echo ""
echo ""
echo "Création de la base et insertion des jeux de test"
echo ""
echo ""

sudo -u postgres psql -c "ALTER USER postgres WITH PASSWORD 'Test';"

# Supprime la base même si des connexions sont encore actives.
sudo -u postgres dropdb --force test_cinetrackers
sudo -u postgres createdb test_cinetrackers

# Exécute les scripts SQL dans la base de test.
sudo -u postgres psql -d test_cinetrackers -f sql/01_jeu_essai_recherche.sql
sudo -u postgres psql -d test_cinetrackers -f sql/02_test_jeu_essai.sql