<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251115142103 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE acte_medical (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE admission (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE affectation_personnel (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE chambre (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE competence_personnel (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE consultation (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE document_medical (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE etablissement (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE evaluation_personnel (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE garde_medicale (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE grade_medical (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE hospitalisation (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE lit (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE medecin (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE patient (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE personnel_sante (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE planning_medecin (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE planning_personnel (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE prescription (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE product (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE rendezvous (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE role (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE service (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE specialite_medicale (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE strategie_transfert (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE suivi_accueil (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE transfert (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE type_personnel_sante (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE type_rendezvous (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE "user" (id SERIAL NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, is_verified BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "user" (email)');
        $this->addSql('CREATE TABLE utilisateur (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE zone_couverture_personnel (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE zone_geographique (id SERIAL NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE messenger_messages (id BIGSERIAL NOT NULL, body TEXT NOT NULL, headers TEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, available_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, delivered_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
        $this->addSql('COMMENT ON COLUMN messenger_messages.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN messenger_messages.available_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN messenger_messages.delivered_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE OR REPLACE FUNCTION notify_messenger_messages() RETURNS TRIGGER AS $$
            BEGIN
                PERFORM pg_notify(\'messenger_messages\', NEW.queue_name::text);
                RETURN NEW;
            END;
        $$ LANGUAGE plpgsql;');
        $this->addSql('DROP TRIGGER IF EXISTS notify_trigger ON messenger_messages;');
        $this->addSql('CREATE TRIGGER notify_trigger AFTER INSERT OR UPDATE ON messenger_messages FOR EACH ROW EXECUTE PROCEDURE notify_messenger_messages();');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP TABLE acte_medical');
        $this->addSql('DROP TABLE admission');
        $this->addSql('DROP TABLE affectation_personnel');
        $this->addSql('DROP TABLE chambre');
        $this->addSql('DROP TABLE competence_personnel');
        $this->addSql('DROP TABLE consultation');
        $this->addSql('DROP TABLE document_medical');
        $this->addSql('DROP TABLE etablissement');
        $this->addSql('DROP TABLE evaluation_personnel');
        $this->addSql('DROP TABLE garde_medicale');
        $this->addSql('DROP TABLE grade_medical');
        $this->addSql('DROP TABLE hospitalisation');
        $this->addSql('DROP TABLE lit');
        $this->addSql('DROP TABLE medecin');
        $this->addSql('DROP TABLE patient');
        $this->addSql('DROP TABLE personnel_sante');
        $this->addSql('DROP TABLE planning_medecin');
        $this->addSql('DROP TABLE planning_personnel');
        $this->addSql('DROP TABLE prescription');
        $this->addSql('DROP TABLE product');
        $this->addSql('DROP TABLE rendezvous');
        $this->addSql('DROP TABLE role');
        $this->addSql('DROP TABLE service');
        $this->addSql('DROP TABLE specialite_medicale');
        $this->addSql('DROP TABLE strategie_transfert');
        $this->addSql('DROP TABLE suivi_accueil');
        $this->addSql('DROP TABLE transfert');
        $this->addSql('DROP TABLE type_personnel_sante');
        $this->addSql('DROP TABLE type_rendezvous');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE zone_couverture_personnel');
        $this->addSql('DROP TABLE zone_geographique');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
