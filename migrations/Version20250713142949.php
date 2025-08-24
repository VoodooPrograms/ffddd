<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250713142949 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE feature_flag_status_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE feature_flag (id VARCHAR(255) NOT NULL, name VARCHAR(100) NOT NULL, description TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN feature_flag.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN feature_flag.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE feature_flag_status (id VARCHAR(255) NOT NULL, feature_flag_id VARCHAR(255) DEFAULT NULL, project_environment_id INT DEFAULT NULL, status SMALLINT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_4E47F4FAA0887FEC ON feature_flag_status (feature_flag_id)');
        $this->addSql('CREATE INDEX IDX_4E47F4FA79890E36 ON feature_flag_status (project_environment_id)');
        $this->addSql('CREATE TABLE project (id VARCHAR(255) NOT NULL, name VARCHAR(100) NOT NULL, description TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN project.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN project.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE project_environment (id INT NOT NULL, project_id VARCHAR(255) NOT NULL, name VARCHAR(100) NOT NULL, is_protected BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8EE929D9166D1F9C ON project_environment (project_id)');
        $this->addSql('ALTER TABLE feature_flag_status ADD CONSTRAINT FK_4E47F4FAA0887FEC FOREIGN KEY (feature_flag_id) REFERENCES feature_flag (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE feature_flag_status ADD CONSTRAINT FK_4E47F4FA79890E36 FOREIGN KEY (project_environment_id) REFERENCES project_environment (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE project_environment ADD CONSTRAINT FK_8EE929D9166D1F9C FOREIGN KEY (project_id) REFERENCES project (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE feature_flag_status_id_seq CASCADE');
        $this->addSql('ALTER TABLE feature_flag_status DROP CONSTRAINT FK_4E47F4FAA0887FEC');
        $this->addSql('ALTER TABLE feature_flag_status DROP CONSTRAINT FK_4E47F4FA79890E36');
        $this->addSql('ALTER TABLE project_environment DROP CONSTRAINT FK_8EE929D9166D1F9C');
        $this->addSql('DROP TABLE feature_flag');
        $this->addSql('DROP TABLE feature_flag_status');
        $this->addSql('DROP TABLE project');
        $this->addSql('DROP TABLE project_environment');
    }
}
