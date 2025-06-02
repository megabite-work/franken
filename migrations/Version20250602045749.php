<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250602045749 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE EXTENSION IF NOT EXISTS postgis WITH SCHEMA public');
        $this->addSql('CREATE TABLE announcement_price_history (id SERIAL NOT NULL, real_estate_announcement_id INT DEFAULT NULL, user_car_announcement_id INT DEFAULT NULL, price DOUBLE PRECISION NOT NULL, "type" VARCHAR(255) NOT NULL, is_reserved BOOLEAN NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, ended_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_75657A6B9CF0D874 ON announcement_price_history (real_estate_announcement_id)');
        $this->addSql('CREATE INDEX IDX_75657A6B805ADC23 ON announcement_price_history (user_car_announcement_id)');
        $this->addSql('COMMENT ON COLUMN announcement_price_history.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN announcement_price_history.ended_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE attribute (id SERIAL NOT NULL, title JSONB NOT NULL, key VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, has_other BOOLEAN NOT NULL, has_comment BOOLEAN NOT NULL, is_multiple_select BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE attribute_category_service (id SERIAL NOT NULL, category_id INT NOT NULL, service_id INT NOT NULL, attribute_id INT NOT NULL, position INT DEFAULT NULL, "type" VARCHAR(255) DEFAULT NULL, is_active BOOLEAN DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_D518985612469DE2 ON attribute_category_service (category_id)');
        $this->addSql('CREATE INDEX IDX_D5189856ED5CA9E6 ON attribute_category_service (service_id)');
        $this->addSql('CREATE INDEX IDX_D5189856B6E62EFA ON attribute_category_service (attribute_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_attribute_category_service ON attribute_category_service (category_id, service_id, attribute_id)');
        $this->addSql('CREATE TABLE attribute_value (id SERIAL NOT NULL, attribute_id INT DEFAULT NULL, title JSONB NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_FE4FBB82B6E62EFA ON attribute_value (attribute_id)');
        $this->addSql('CREATE TABLE banner (id SERIAL NOT NULL, title VARCHAR(255) NOT NULL, "sort" INT NOT NULL, image VARCHAR(255) DEFAULT NULL, link VARCHAR(255) DEFAULT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE category (id SERIAL NOT NULL, parent_id INT DEFAULT NULL, title JSONB NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_64C19C1727ACA70 ON category (parent_id)');
        $this->addSql('CREATE TABLE category_service (id SERIAL NOT NULL, category_id INT NOT NULL, service_id INT NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_2645DAAC12469DE2 ON category_service (category_id)');
        $this->addSql('CREATE INDEX IDX_2645DAACED5CA9E6 ON category_service (service_id)');
        $this->addSql('CREATE TABLE click_transaction (id SERIAL NOT NULL, user_transaction_id INT NOT NULL, click_trans_id INT NOT NULL, service_id INT NOT NULL, click_paydoc_id INT NOT NULL, merchant_trans_id VARCHAR(255) NOT NULL, merchant_prepare_id INT NOT NULL, amount DOUBLE PRECISION NOT NULL, action INT NOT NULL, error INT NOT NULL, error_note VARCHAR(255) NOT NULL, sign_time VARCHAR(255) NOT NULL, sign_string VARCHAR(255) NOT NULL, res_error INT NOT NULL, res_error_note VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_D664FBB44451456 ON click_transaction (user_transaction_id)');
        $this->addSql('CREATE TABLE currency_rate (id SERIAL NOT NULL, title JSONB NOT NULL, code VARCHAR(255) NOT NULL, rate DOUBLE PRECISION NOT NULL, date VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE identification (id SERIAL NOT NULL, request_id VARCHAR(64) NOT NULL, ip VARCHAR(32) NOT NULL, authorization_code VARCHAR(64) DEFAULT NULL, identifier_code VARCHAR(64) DEFAULT NULL, identifier VARCHAR(32) DEFAULT NULL, signature VARCHAR(255) DEFAULT NULL, user_data JSONB DEFAULT NULL, expired_at INT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE location (id SERIAL NOT NULL, parent_id INT DEFAULT NULL, title JSONB NOT NULL, code VARCHAR(255) NOT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_5E9E89CB727ACA70 ON location (parent_id)');
        $this->addSql('CREATE TABLE message (id SERIAL NOT NULL, title VARCHAR(255) NOT NULL, body TEXT DEFAULT NULL, image VARCHAR(255) NOT NULL, is_published BOOLEAN NOT NULL, device_count INT NOT NULL, click_count INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE onboarding (id SERIAL NOT NULL, title JSONB NOT NULL, "order" INT NOT NULL, image VARCHAR(255) DEFAULT NULL, description JSONB DEFAULT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE otp (id SERIAL NOT NULL, phone VARCHAR(255) NOT NULL, code VARCHAR(255) NOT NULL, expires_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN otp.expires_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE payme_transaction (id SERIAL NOT NULL, user_transaction_id INT NOT NULL, transaction_id VARCHAR(255) NOT NULL, state INT DEFAULT NULL, amount INT DEFAULT NULL, reason INT DEFAULT NULL, payme_time INT DEFAULT NULL, cancel_time INT DEFAULT NULL, create_time INT DEFAULT NULL, perform_time INT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_35F8096444451456 ON payme_transaction (user_transaction_id)');
        $this->addSql('CREATE TABLE real_estate (id SERIAL NOT NULL, user_id INT DEFAULT NULL, cadastre_code VARCHAR(255) NOT NULL, title VARCHAR(255) NOT NULL, address JSONB NOT NULL, inv_cost INT DEFAULT NULL, total_area DOUBLE PRECISION DEFAULT NULL, land_area DOUBLE PRECISION DEFAULT NULL, extra_land_area DOUBLE PRECISION DEFAULT NULL, percentage DOUBLE PRECISION DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_DE4E97A8A76ED395 ON real_estate (user_id)');
        $this->addSql('CREATE TABLE real_estate_announcement (id SERIAL NOT NULL, user_id INT NOT NULL, real_estate_id INT NOT NULL, category_id INT NOT NULL, service_id INT NOT NULL, operator_id INT DEFAULT NULL, slug VARCHAR(255) NOT NULL, price JSONB NOT NULL, currency VARCHAR(10) NOT NULL, images JSONB DEFAULT NULL, videos JSONB DEFAULT NULL, address JSONB DEFAULT NULL, location GEOGRAPHY(POINT, 4326) DEFAULT NULL, area DOUBLE PRECISION DEFAULT NULL, views INT DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, surrounding_objects JSONB DEFAULT NULL, price_options JSONB DEFAULT NULL, details JSONB DEFAULT NULL, infrastructures JSONB DEFAULT NULL, additional_facility JSONB DEFAULT NULL, planning_image VARCHAR(255) DEFAULT NULL, floor_count INT DEFAULT NULL, floor INT DEFAULT NULL, room_count INT DEFAULT NULL, gate_count INT DEFAULT NULL, land_area DOUBLE PRECISION DEFAULT NULL, bussiness_type VARCHAR(255) DEFAULT NULL, building_materials JSONB DEFAULT NULL, building_style JSONB DEFAULT NULL, home_details JSONB DEFAULT NULL, home_plan JSONB DEFAULT NULL, equipment JSONB DEFAULT NULL, message TEXT DEFAULT NULL, is_reposition BOOLEAN NOT NULL, send_moderation_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, expired_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, stopped_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, payed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, accepted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8354E0BAA76ED395 ON real_estate_announcement (user_id)');
        $this->addSql('CREATE INDEX IDX_8354E0BA1E4EB97C ON real_estate_announcement (real_estate_id)');
        $this->addSql('CREATE INDEX IDX_8354E0BA12469DE2 ON real_estate_announcement (category_id)');
        $this->addSql('CREATE INDEX IDX_8354E0BAED5CA9E6 ON real_estate_announcement (service_id)');
        $this->addSql('CREATE INDEX IDX_8354E0BA584598A3 ON real_estate_announcement (operator_id)');
        $this->addSql('COMMENT ON COLUMN real_estate_announcement.send_moderation_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN real_estate_announcement.expired_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN real_estate_announcement.stopped_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN real_estate_announcement.payed_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN real_estate_announcement.accepted_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE refresh_tokens (id SERIAL NOT NULL, refresh_token VARCHAR(128) NOT NULL, username VARCHAR(255) NOT NULL, valid TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9BACE7E1C74F2195 ON refresh_tokens (refresh_token)');
        $this->addSql('CREATE TABLE service (id SERIAL NOT NULL, title JSONB NOT NULL, price DOUBLE PRECISION DEFAULT NULL, price_option VARCHAR(255) DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, description JSONB DEFAULT NULL, type VARCHAR(255) NOT NULL, is_active BOOLEAN NOT NULL, key VARCHAR(255) DEFAULT NULL, "sort" INT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE tariff (id SERIAL NOT NULL, title VARCHAR(255) DEFAULT NULL, "limit" INT NOT NULL, price DOUBLE PRECISION NOT NULL, sale DOUBLE PRECISION NOT NULL, "type" VARCHAR(255) NOT NULL, billing_cycle VARCHAR(255) DEFAULT NULL, expires_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN tariff.expires_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE "user" (id SERIAL NOT NULL, identification_id INT DEFAULT NULL, phone VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, username VARCHAR(255) DEFAULT NULL, first_name VARCHAR(255) DEFAULT NULL, last_name VARCHAR(255) DEFAULT NULL, pincode VARCHAR(255) DEFAULT NULL, balance DOUBLE PRECISION NOT NULL, lang VARCHAR(30) DEFAULT NULL, role VARCHAR(30) NOT NULL, bonus JSONB DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D6494DFE3A85 ON "user" (identification_id)');
        $this->addSql('CREATE TABLE user_activity (id SERIAL NOT NULL, user_id INT NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, ended_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, duration_in_seconds INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4CF9ED5AA76ED395 ON user_activity (user_id)');
        $this->addSql('CREATE TABLE user_announcement_access (id SERIAL NOT NULL, user_id INT NOT NULL, type VARCHAR(255) NOT NULL, announcement_id INT NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, device_token VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_347FF27DA76ED395 ON user_announcement_access (user_id)');
        $this->addSql('COMMENT ON COLUMN user_announcement_access.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE user_car (id SERIAL NOT NULL, user_id INT DEFAULT NULL, model VARCHAR(255) NOT NULL, color VARCHAR(255) NOT NULL, manufacturing_year INT NOT NULL, autotype VARCHAR(255) NOT NULL, body_number VARCHAR(255) DEFAULT NULL, engine_number VARCHAR(255) DEFAULT NULL, shassi_number VARCHAR(255) DEFAULT NULL, reg_number VARCHAR(255) NOT NULL, reg_date VARCHAR(255) NOT NULL, division VARCHAR(255) NOT NULL, owner VARCHAR(255) NOT NULL, owner_address VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_9C2B8716A76ED395 ON user_car (user_id)');
        $this->addSql('CREATE TABLE user_car_announcement (id SERIAL NOT NULL, user_id INT NOT NULL, user_car_id INT NOT NULL, category_id INT NOT NULL, service_id INT NOT NULL, operator_id INT DEFAULT NULL, slug VARCHAR(255) NOT NULL, price JSONB NOT NULL, currency VARCHAR(10) NOT NULL, images JSONB DEFAULT NULL, videos JSONB DEFAULT NULL, address JSONB DEFAULT NULL, location GEOGRAPHY(POINT, 4326) DEFAULT NULL, views INT DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, price_options JSONB DEFAULT NULL, details JSONB DEFAULT NULL, fuel_type JSONB DEFAULT NULL, engine_size DOUBLE PRECISION DEFAULT NULL, engine_type VARCHAR(255) DEFAULT NULL, transmission VARCHAR(255) DEFAULT NULL, body_type VARCHAR(255) DEFAULT NULL, manufacturing_year INT DEFAULT NULL, color VARCHAR(255) DEFAULT NULL, state VARCHAR(255) DEFAULT NULL, driven_km INT DEFAULT NULL, message TEXT DEFAULT NULL, is_reposition BOOLEAN NOT NULL, send_moderation_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, expired_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, stopped_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, payed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, accepted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_69752429A76ED395 ON user_car_announcement (user_id)');
        $this->addSql('CREATE INDEX IDX_69752429A694EDA2 ON user_car_announcement (user_car_id)');
        $this->addSql('CREATE INDEX IDX_6975242912469DE2 ON user_car_announcement (category_id)');
        $this->addSql('CREATE INDEX IDX_69752429ED5CA9E6 ON user_car_announcement (service_id)');
        $this->addSql('CREATE INDEX IDX_69752429584598A3 ON user_car_announcement (operator_id)');
        $this->addSql('COMMENT ON COLUMN user_car_announcement.send_moderation_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN user_car_announcement.expired_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN user_car_announcement.stopped_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN user_car_announcement.payed_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN user_car_announcement.accepted_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE user_device (id SERIAL NOT NULL, user_id INT DEFAULT NULL, device_token VARCHAR(255) NOT NULL, device_type VARCHAR(255) NOT NULL, os_version VARCHAR(255) DEFAULT NULL, app_version VARCHAR(255) DEFAULT NULL, last_active_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, bonus INT DEFAULT NULL, lang VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_6C7DADB399B2415C ON user_device (device_token)');
        $this->addSql('CREATE INDEX IDX_6C7DADB3A76ED395 ON user_device (user_id)');
        $this->addSql('COMMENT ON COLUMN user_device.last_active_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE user_favorite (id SERIAL NOT NULL, user_id INT DEFAULT NULL, filter JSONB DEFAULT NULL, announcement_id INT DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, is_active BOOLEAN NOT NULL, auto_notify BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_88486AD9A76ED395 ON user_favorite (user_id)');
        $this->addSql('CREATE TABLE user_service (id SERIAL NOT NULL, user_id INT NOT NULL, service_id INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_B99084D8A76ED395 ON user_service (user_id)');
        $this->addSql('CREATE INDEX IDX_B99084D8ED5CA9E6 ON user_service (service_id)');
        $this->addSql('CREATE TABLE user_tariff (id SERIAL NOT NULL, user_id INT NOT NULL, tariff_id INT DEFAULT NULL, used INT NOT NULL, daily_used INT NOT NULL, "limit" INT NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, expires_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_F1373B40A76ED395 ON user_tariff (user_id)');
        $this->addSql('CREATE INDEX IDX_F1373B4092348FD2 ON user_tariff (tariff_id)');
        $this->addSql('COMMENT ON COLUMN user_tariff.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN user_tariff.expires_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE user_transaction (id SERIAL NOT NULL, user_id INT NOT NULL, type VARCHAR(255) NOT NULL, amount DOUBLE PRECISION NOT NULL, why VARCHAR(255) NOT NULL, source VARCHAR(255) DEFAULT NULL, status VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_DB2CCC44A76ED395 ON user_transaction (user_id)');
        $this->addSql('ALTER TABLE announcement_price_history ADD CONSTRAINT FK_75657A6B9CF0D874 FOREIGN KEY (real_estate_announcement_id) REFERENCES real_estate_announcement (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE announcement_price_history ADD CONSTRAINT FK_75657A6B805ADC23 FOREIGN KEY (user_car_announcement_id) REFERENCES user_car_announcement (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE attribute_category_service ADD CONSTRAINT FK_D518985612469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE attribute_category_service ADD CONSTRAINT FK_D5189856ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE attribute_category_service ADD CONSTRAINT FK_D5189856B6E62EFA FOREIGN KEY (attribute_id) REFERENCES attribute (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE attribute_value ADD CONSTRAINT FK_FE4FBB82B6E62EFA FOREIGN KEY (attribute_id) REFERENCES attribute (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE category ADD CONSTRAINT FK_64C19C1727ACA70 FOREIGN KEY (parent_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE category_service ADD CONSTRAINT FK_2645DAAC12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE category_service ADD CONSTRAINT FK_2645DAACED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE click_transaction ADD CONSTRAINT FK_D664FBB44451456 FOREIGN KEY (user_transaction_id) REFERENCES user_transaction (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB727ACA70 FOREIGN KEY (parent_id) REFERENCES location (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE payme_transaction ADD CONSTRAINT FK_35F8096444451456 FOREIGN KEY (user_transaction_id) REFERENCES user_transaction (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE real_estate ADD CONSTRAINT FK_DE4E97A8A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE real_estate_announcement ADD CONSTRAINT FK_8354E0BAA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE real_estate_announcement ADD CONSTRAINT FK_8354E0BA1E4EB97C FOREIGN KEY (real_estate_id) REFERENCES real_estate (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE real_estate_announcement ADD CONSTRAINT FK_8354E0BA12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE real_estate_announcement ADD CONSTRAINT FK_8354E0BAED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE real_estate_announcement ADD CONSTRAINT FK_8354E0BA584598A3 FOREIGN KEY (operator_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "user" ADD CONSTRAINT FK_8D93D6494DFE3A85 FOREIGN KEY (identification_id) REFERENCES identification (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_activity ADD CONSTRAINT FK_4CF9ED5AA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_announcement_access ADD CONSTRAINT FK_347FF27DA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_car ADD CONSTRAINT FK_9C2B8716A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_car_announcement ADD CONSTRAINT FK_69752429A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_car_announcement ADD CONSTRAINT FK_69752429A694EDA2 FOREIGN KEY (user_car_id) REFERENCES user_car (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_car_announcement ADD CONSTRAINT FK_6975242912469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_car_announcement ADD CONSTRAINT FK_69752429ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_car_announcement ADD CONSTRAINT FK_69752429584598A3 FOREIGN KEY (operator_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_device ADD CONSTRAINT FK_6C7DADB3A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_favorite ADD CONSTRAINT FK_88486AD9A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_service ADD CONSTRAINT FK_B99084D8A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_service ADD CONSTRAINT FK_B99084D8ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_tariff ADD CONSTRAINT FK_F1373B40A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_tariff ADD CONSTRAINT FK_F1373B4092348FD2 FOREIGN KEY (tariff_id) REFERENCES tariff (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_transaction ADD CONSTRAINT FK_DB2CCC44A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE announcement_price_history DROP CONSTRAINT FK_75657A6B9CF0D874');
        $this->addSql('ALTER TABLE announcement_price_history DROP CONSTRAINT FK_75657A6B805ADC23');
        $this->addSql('ALTER TABLE attribute_category_service DROP CONSTRAINT FK_D518985612469DE2');
        $this->addSql('ALTER TABLE attribute_category_service DROP CONSTRAINT FK_D5189856ED5CA9E6');
        $this->addSql('ALTER TABLE attribute_category_service DROP CONSTRAINT FK_D5189856B6E62EFA');
        $this->addSql('ALTER TABLE attribute_value DROP CONSTRAINT FK_FE4FBB82B6E62EFA');
        $this->addSql('ALTER TABLE category DROP CONSTRAINT FK_64C19C1727ACA70');
        $this->addSql('ALTER TABLE category_service DROP CONSTRAINT FK_2645DAAC12469DE2');
        $this->addSql('ALTER TABLE category_service DROP CONSTRAINT FK_2645DAACED5CA9E6');
        $this->addSql('ALTER TABLE click_transaction DROP CONSTRAINT FK_D664FBB44451456');
        $this->addSql('ALTER TABLE location DROP CONSTRAINT FK_5E9E89CB727ACA70');
        $this->addSql('ALTER TABLE payme_transaction DROP CONSTRAINT FK_35F8096444451456');
        $this->addSql('ALTER TABLE real_estate DROP CONSTRAINT FK_DE4E97A8A76ED395');
        $this->addSql('ALTER TABLE real_estate_announcement DROP CONSTRAINT FK_8354E0BAA76ED395');
        $this->addSql('ALTER TABLE real_estate_announcement DROP CONSTRAINT FK_8354E0BA1E4EB97C');
        $this->addSql('ALTER TABLE real_estate_announcement DROP CONSTRAINT FK_8354E0BA12469DE2');
        $this->addSql('ALTER TABLE real_estate_announcement DROP CONSTRAINT FK_8354E0BAED5CA9E6');
        $this->addSql('ALTER TABLE real_estate_announcement DROP CONSTRAINT FK_8354E0BA584598A3');
        $this->addSql('ALTER TABLE "user" DROP CONSTRAINT FK_8D93D6494DFE3A85');
        $this->addSql('ALTER TABLE user_activity DROP CONSTRAINT FK_4CF9ED5AA76ED395');
        $this->addSql('ALTER TABLE user_announcement_access DROP CONSTRAINT FK_347FF27DA76ED395');
        $this->addSql('ALTER TABLE user_car DROP CONSTRAINT FK_9C2B8716A76ED395');
        $this->addSql('ALTER TABLE user_car_announcement DROP CONSTRAINT FK_69752429A76ED395');
        $this->addSql('ALTER TABLE user_car_announcement DROP CONSTRAINT FK_69752429A694EDA2');
        $this->addSql('ALTER TABLE user_car_announcement DROP CONSTRAINT FK_6975242912469DE2');
        $this->addSql('ALTER TABLE user_car_announcement DROP CONSTRAINT FK_69752429ED5CA9E6');
        $this->addSql('ALTER TABLE user_car_announcement DROP CONSTRAINT FK_69752429584598A3');
        $this->addSql('ALTER TABLE user_device DROP CONSTRAINT FK_6C7DADB3A76ED395');
        $this->addSql('ALTER TABLE user_favorite DROP CONSTRAINT FK_88486AD9A76ED395');
        $this->addSql('ALTER TABLE user_service DROP CONSTRAINT FK_B99084D8A76ED395');
        $this->addSql('ALTER TABLE user_service DROP CONSTRAINT FK_B99084D8ED5CA9E6');
        $this->addSql('ALTER TABLE user_tariff DROP CONSTRAINT FK_F1373B40A76ED395');
        $this->addSql('ALTER TABLE user_tariff DROP CONSTRAINT FK_F1373B4092348FD2');
        $this->addSql('ALTER TABLE user_transaction DROP CONSTRAINT FK_DB2CCC44A76ED395');
        $this->addSql('DROP TABLE announcement_price_history');
        $this->addSql('DROP TABLE attribute');
        $this->addSql('DROP TABLE attribute_category_service');
        $this->addSql('DROP TABLE attribute_value');
        $this->addSql('DROP TABLE banner');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE category_service');
        $this->addSql('DROP TABLE click_transaction');
        $this->addSql('DROP TABLE currency_rate');
        $this->addSql('DROP TABLE identification');
        $this->addSql('DROP TABLE location');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE onboarding');
        $this->addSql('DROP TABLE otp');
        $this->addSql('DROP TABLE payme_transaction');
        $this->addSql('DROP TABLE real_estate');
        $this->addSql('DROP TABLE real_estate_announcement');
        $this->addSql('DROP TABLE refresh_tokens');
        $this->addSql('DROP TABLE service');
        $this->addSql('DROP TABLE tariff');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE user_activity');
        $this->addSql('DROP TABLE user_announcement_access');
        $this->addSql('DROP TABLE user_car');
        $this->addSql('DROP TABLE user_car_announcement');
        $this->addSql('DROP TABLE user_device');
        $this->addSql('DROP TABLE user_favorite');
        $this->addSql('DROP TABLE user_service');
        $this->addSql('DROP TABLE user_tariff');
        $this->addSql('DROP TABLE user_transaction');
    }
}
