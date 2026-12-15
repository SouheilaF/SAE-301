echo ""
echo ""
echo ""
echo "Création de la base et insertion des jeux de test"
echo ""
echo ""

sudo -u postgres psql -c "ALTER USER postgres WITH PASSWORD 'Test';"

sudo -u postgres dropdb --force test_cinetrackers
sudo -u postgres createdb test_cinetrackers
sudo -u postgres psql -d test_cinetrackers -f sql/01_jeu_essai_comparaison.sql
sudo -u postgres psql -d test_cinetrackers -f sql/02_test_jeu_essai.sql