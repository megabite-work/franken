<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250824165901 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE EXTENSION IF NOT EXISTS postgis WITH SCHEMA public');
        $this->addSql('CREATE TABLE announcement (id SERIAL NOT NULL, user_id INT NOT NULL, category_id INT NOT NULL, real_estate_id INT DEFAULT NULL, user_car_id INT DEFAULT NULL, slug VARCHAR(255) NOT NULL, price JSONB NOT NULL, currency VARCHAR(10) NOT NULL, images JSONB DEFAULT NULL, videos JSONB DEFAULT NULL, address JSONB DEFAULT NULL, location GEOGRAPHY(POINT, 4326) DEFAULT NULL, views INT NOT NULL, status VARCHAR(255) DEFAULT NULL, price_options JSONB DEFAULT NULL, details JSONB DEFAULT NULL, message TEXT DEFAULT NULL, send_moderation_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, expired_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, top_expired_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, stopped_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, payed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, accepted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, deal_type VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, discriminator VARCHAR(255) NOT NULL, area DOUBLE PRECISION DEFAULT NULL, surrounding_objects JSONB DEFAULT NULL, infrastructures JSONB DEFAULT NULL, additional_facility JSONB DEFAULT NULL, planning_image VARCHAR(255) DEFAULT NULL, floor_count INT DEFAULT NULL, floor INT DEFAULT NULL, room_count INT DEFAULT NULL, gate_count INT DEFAULT NULL, land_area DOUBLE PRECISION DEFAULT NULL, bussiness_type VARCHAR(255) DEFAULT NULL, building_materials JSONB DEFAULT NULL, building_style JSONB DEFAULT NULL, home_details JSONB DEFAULT NULL, house_details JSONB DEFAULT NULL, home_plan JSONB DEFAULT NULL, equipment JSONB DEFAULT NULL, fuel_type JSONB DEFAULT NULL, engine_size DOUBLE PRECISION DEFAULT NULL, engine_type VARCHAR(255) DEFAULT NULL, transmission VARCHAR(255) DEFAULT NULL, body_type VARCHAR(255) DEFAULT NULL, manufacturing_year INT DEFAULT NULL, color VARCHAR(255) DEFAULT NULL, state VARCHAR(255) DEFAULT NULL, driven_km INT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_4DB9D91CA76ED395 ON announcement (user_id)');
        $this->addSql('CREATE INDEX IDX_4DB9D91C12469DE2 ON announcement (category_id)');
        $this->addSql('CREATE INDEX IDX_4DB9D91C1E4EB97C ON announcement (real_estate_id)');
        $this->addSql('CREATE INDEX IDX_4DB9D91CA694EDA2 ON announcement (user_car_id)');
        $this->addSql('COMMENT ON COLUMN announcement.send_moderation_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN announcement.expired_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN announcement.top_expired_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN announcement.stopped_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN announcement.payed_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN announcement.accepted_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE announcement_access (id SERIAL NOT NULL, user_id INT NOT NULL, announcement_id INT NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, device_token VARCHAR(255) DEFAULT NULL, tariff_name VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_1EBC9D0FA76ED395 ON announcement_access (user_id)');
        $this->addSql('CREATE INDEX IDX_1EBC9D0F913AEA17 ON announcement_access (announcement_id)');
        $this->addSql('COMMENT ON COLUMN announcement_access.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE announcement_history (id SERIAL NOT NULL, announcement_id INT DEFAULT NULL, price DOUBLE PRECISION NOT NULL, percentage DOUBLE PRECISION NOT NULL, "type" VARCHAR(255) NOT NULL, is_reserved BOOLEAN NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, ended_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_DB1B2D81913AEA17 ON announcement_history (announcement_id)');
        $this->addSql('COMMENT ON COLUMN announcement_history.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN announcement_history.ended_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE attribute (id SERIAL NOT NULL, title JSONB NOT NULL, key VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE attribute_category_deal_type (id SERIAL NOT NULL, category_id INT NOT NULL, attribute_id INT NOT NULL, deal_type VARCHAR(255) NOT NULL, position INT DEFAULT NULL, "type" VARCHAR(255) NOT NULL, view_type VARCHAR(255) NOT NULL, is_active BOOLEAN DEFAULT NULL, has_other_field BOOLEAN DEFAULT NULL, values JSONB DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8B423A6012469DE2 ON attribute_category_deal_type (category_id)');
        $this->addSql('CREATE INDEX IDX_8B423A60B6E62EFA ON attribute_category_deal_type (attribute_id)');
        $this->addSql('CREATE UNIQUE INDEX unique_attribute_category_deal_type ON attribute_category_deal_type (category_id, deal_type, attribute_id)');
        $this->addSql('CREATE TABLE banner (id SERIAL NOT NULL, title VARCHAR(255) NOT NULL, "sort" INT NOT NULL, image VARCHAR(255) DEFAULT NULL, link VARCHAR(255) DEFAULT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE category (id SERIAL NOT NULL, parent_id INT DEFAULT NULL, title JSONB NOT NULL, type VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_64C19C1727ACA70 ON category (parent_id)');
        $this->addSql('CREATE TABLE category_deal_type (id SERIAL NOT NULL, category_id INT NOT NULL, deal_type VARCHAR(255) NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_FDC3E0B612469DE2 ON category_deal_type (category_id)');
        $this->addSql('CREATE TABLE click_transaction (id SERIAL NOT NULL, user_transaction_id INT NOT NULL, click_trans_id INT NOT NULL, service_id INT NOT NULL, click_paydoc_id INT NOT NULL, merchant_trans_id VARCHAR(255) NOT NULL, merchant_prepare_id INT NOT NULL, amount DOUBLE PRECISION NOT NULL, action INT NOT NULL, error INT NOT NULL, error_note VARCHAR(255) NOT NULL, sign_time VARCHAR(255) NOT NULL, sign_string VARCHAR(255) NOT NULL, res_error INT NOT NULL, res_error_note VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_D664FBB44451456 ON click_transaction (user_transaction_id)');
        $this->addSql('CREATE TABLE currency_rate (id SERIAL NOT NULL, title JSONB NOT NULL, code VARCHAR(255) NOT NULL, rate DOUBLE PRECISION NOT NULL, date VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE file (id SERIAL NOT NULL, created_by_id INT DEFAULT NULL, original_name VARCHAR(512) NOT NULL, file_name VARCHAR(512) NOT NULL, file_key VARCHAR(255) NOT NULL, path VARCHAR(512) NOT NULL, size INT DEFAULT NULL, mime_type VARCHAR(255) DEFAULT NULL, target_class VARCHAR(255) DEFAULT NULL, target_id INT DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, subtype VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_8C9F3610B03A8386 ON file (created_by_id)');
        $this->addSql('CREATE INDEX IDX_8C9F3610158E0B6651E08293 ON file (target_id, target_class)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8C9F3610A5D32530 ON file (file_key)');
        $this->addSql('CREATE TABLE identification (id SERIAL NOT NULL, request_id VARCHAR(64) NOT NULL, ip VARCHAR(32) NOT NULL, authorization_code VARCHAR(64) DEFAULT NULL, identifier_code VARCHAR(64) DEFAULT NULL, identifier VARCHAR(32) DEFAULT NULL, signature VARCHAR(255) DEFAULT NULL, user_data JSONB DEFAULT NULL, expired_at INT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE location (id SERIAL NOT NULL, parent_id INT DEFAULT NULL, title JSONB NOT NULL, code VARCHAR(255) NOT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_5E9E89CB727ACA70 ON location (parent_id)');
        $this->addSql('CREATE TABLE message (id SERIAL NOT NULL, title VARCHAR(255) NOT NULL, body TEXT DEFAULT NULL, image VARCHAR(255) NOT NULL, is_published BOOLEAN NOT NULL, device_count INT NOT NULL, click_count INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE moderation_history (id SERIAL NOT NULL, announcement_id INT DEFAULT NULL, moderator_id INT DEFAULT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, finished_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, status VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_CF9BBD4913AEA17 ON moderation_history (announcement_id)');
        $this->addSql('CREATE INDEX IDX_CF9BBD4D0AFA354 ON moderation_history (moderator_id)');
        $this->addSql('COMMENT ON COLUMN moderation_history.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN moderation_history.finished_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE onboarding (id SERIAL NOT NULL, title JSONB NOT NULL, "order" INT NOT NULL, image VARCHAR(255) DEFAULT NULL, description JSONB DEFAULT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE otp (id SERIAL NOT NULL, phone VARCHAR(255) NOT NULL, code VARCHAR(255) NOT NULL, expires_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN otp.expires_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE partner (id SERIAL NOT NULL, password VARCHAR(255) NOT NULL, lang VARCHAR(255) DEFAULT NULL, role VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, login VARCHAR(255) DEFAULT NULL, full_name VARCHAR(255) DEFAULT NULL, is_active BOOLEAN DEFAULT NULL, commission DOUBLE PRECISION DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE partner_service (id SERIAL NOT NULL, partner_id INT DEFAULT NULL, service_id INT DEFAULT NULL, price DOUBLE PRECISION DEFAULT NULL, price_option VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_2677F9CF9393F8FE ON partner_service (partner_id)');
        $this->addSql('CREATE INDEX IDX_2677F9CFED5CA9E6 ON partner_service (service_id)');
        $this->addSql('CREATE TABLE payme_transaction (id SERIAL NOT NULL, user_transaction_id INT NOT NULL, transaction_id VARCHAR(255) NOT NULL, state INT DEFAULT NULL, amount INT DEFAULT NULL, reason INT DEFAULT NULL, payme_time INT DEFAULT NULL, cancel_time INT DEFAULT NULL, create_time INT DEFAULT NULL, perform_time INT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_35F8096444451456 ON payme_transaction (user_transaction_id)');
        $this->addSql('CREATE TABLE real_estate (id SERIAL NOT NULL, user_id INT DEFAULT NULL, cadastre_code VARCHAR(255) NOT NULL, title VARCHAR(255) NOT NULL, address JSONB NOT NULL, inv_cost INT DEFAULT NULL, total_area DOUBLE PRECISION DEFAULT NULL, land_area DOUBLE PRECISION DEFAULT NULL, extra_land_area DOUBLE PRECISION DEFAULT NULL, percentage DOUBLE PRECISION DEFAULT NULL, category_id INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_DE4E97A8A76ED395 ON real_estate (user_id)');
        $this->addSql('CREATE TABLE refresh_tokens (id SERIAL NOT NULL, refresh_token VARCHAR(128) NOT NULL, username VARCHAR(255) NOT NULL, valid TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9BACE7E1C74F2195 ON refresh_tokens (refresh_token)');
        $this->addSql('CREATE TABLE service (id SERIAL NOT NULL, title JSONB NOT NULL, price DOUBLE PRECISION DEFAULT NULL, price_option VARCHAR(255) DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, description JSONB DEFAULT NULL, type VARCHAR(255) NOT NULL, is_active BOOLEAN NOT NULL, key VARCHAR(255) DEFAULT NULL, "sort" INT DEFAULT NULL, announcement_type VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE service_request (id SERIAL NOT NULL, user_id INT DEFAULT NULL, moderator_id INT DEFAULT NULL, slug VARCHAR(255) NOT NULL, object TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_F413DD03A76ED395 ON service_request (user_id)');
        $this->addSql('CREATE INDEX IDX_F413DD03D0AFA354 ON service_request (moderator_id)');
        $this->addSql('CREATE TABLE service_request_item (id SERIAL NOT NULL, service_id INT DEFAULT NULL, service_request_id INT DEFAULT NULL, partner_id INT DEFAULT NULL, status VARCHAR(255) NOT NULL, message TEXT DEFAULT NULL, price DOUBLE PRECISION DEFAULT NULL, commission DOUBLE PRECISION DEFAULT NULL, price_option VARCHAR(255) DEFAULT NULL, accepted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, cancelled_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, rejected_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, ended_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, payed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_BF107701ED5CA9E6 ON service_request_item (service_id)');
        $this->addSql('CREATE INDEX IDX_BF107701D42F8111 ON service_request_item (service_request_id)');
        $this->addSql('CREATE INDEX IDX_BF1077019393F8FE ON service_request_item (partner_id)');
        $this->addSql('COMMENT ON COLUMN service_request_item.accepted_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN service_request_item.cancelled_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN service_request_item.rejected_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN service_request_item.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN service_request_item.ended_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN service_request_item.payed_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE staff (id SERIAL NOT NULL, password VARCHAR(255) NOT NULL, lang VARCHAR(255) DEFAULT NULL, role VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, login VARCHAR(255) NOT NULL, full_name VARCHAR(255) DEFAULT NULL, is_active BOOLEAN DEFAULT NULL, types JSONB DEFAULT NULL, scopes JSONB DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE suggestion (id SERIAL NOT NULL, user_id INT DEFAULT NULL, phone VARCHAR(255) DEFAULT NULL, message TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_DD80F31BA76ED395 ON suggestion (user_id)');
        $this->addSql('CREATE TABLE tariff (id SERIAL NOT NULL, title JSONB DEFAULT NULL, "limit" INT NOT NULL, price DOUBLE PRECISION NOT NULL, sale DOUBLE PRECISION NOT NULL, "type" VARCHAR(255) NOT NULL, billing_cycle VARCHAR(255) DEFAULT NULL, expires_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, is_active BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN tariff.expires_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE "user" (id SERIAL NOT NULL, identification_id INT DEFAULT NULL, password VARCHAR(255) NOT NULL, lang VARCHAR(255) DEFAULT NULL, role VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, phone VARCHAR(255) DEFAULT NULL, first_name VARCHAR(255) DEFAULT NULL, last_name VARCHAR(255) DEFAULT NULL, pincode VARCHAR(255) DEFAULT NULL, balance DOUBLE PRECISION NOT NULL, is_enabled_push_notification BOOLEAN DEFAULT true, bonus JSONB DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D6494DFE3A85 ON "user" (identification_id)');
        $this->addSql('CREATE TABLE user_activity (id SERIAL NOT NULL, user_id INT NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, ended_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, duration_in_seconds INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4CF9ED5AA76ED395 ON user_activity (user_id)');
        $this->addSql('CREATE TABLE user_car (id SERIAL NOT NULL, user_id INT DEFAULT NULL, model VARCHAR(255) NOT NULL, color VARCHAR(255) NOT NULL, manufacturing_year INT NOT NULL, autotype VARCHAR(255) NOT NULL, body_number VARCHAR(255) DEFAULT NULL, engine_number VARCHAR(255) DEFAULT NULL, shassi_number VARCHAR(255) DEFAULT NULL, reg_number VARCHAR(255) NOT NULL, reg_date VARCHAR(255) NOT NULL, division VARCHAR(255) NOT NULL, owner VARCHAR(255) NOT NULL, owner_address VARCHAR(255) NOT NULL, category_id INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_9C2B8716A76ED395 ON user_car (user_id)');
        $this->addSql('CREATE TABLE user_device (id SERIAL NOT NULL, user_id INT DEFAULT NULL, device_token VARCHAR(255) NOT NULL, device_type VARCHAR(255) NOT NULL, os_version VARCHAR(255) DEFAULT NULL, app_version VARCHAR(255) DEFAULT NULL, last_active_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, bonus INT DEFAULT NULL, lang VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_6C7DADB399B2415C ON user_device (device_token)');
        $this->addSql('CREATE INDEX IDX_6C7DADB3A76ED395 ON user_device (user_id)');
        $this->addSql('COMMENT ON COLUMN user_device.last_active_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE user_favorite (id SERIAL NOT NULL, announcement_id INT DEFAULT NULL, user_id INT DEFAULT NULL, filter JSONB DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, is_active BOOLEAN NOT NULL, auto_notify BOOLEAN NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_88486AD9913AEA17 ON user_favorite (announcement_id)');
        $this->addSql('CREATE INDEX IDX_88486AD9A76ED395 ON user_favorite (user_id)');
        $this->addSql('CREATE TABLE user_service (id SERIAL NOT NULL, user_id INT NOT NULL, service_id INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_B99084D8A76ED395 ON user_service (user_id)');
        $this->addSql('CREATE INDEX IDX_B99084D8ED5CA9E6 ON user_service (service_id)');
        $this->addSql('CREATE TABLE user_tariff (id SERIAL NOT NULL, user_id INT NOT NULL, tariff_id INT DEFAULT NULL, used INT NOT NULL, daily_used INT NOT NULL, "limit" INT NOT NULL, started_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, expires_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_F1373B40A76ED395 ON user_tariff (user_id)');
        $this->addSql('CREATE INDEX IDX_F1373B4092348FD2 ON user_tariff (tariff_id)');
        $this->addSql('COMMENT ON COLUMN user_tariff.started_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN user_tariff.expires_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE user_transaction (id SERIAL NOT NULL, user_id INT NOT NULL, tariff_id INT DEFAULT NULL, announcement_id INT DEFAULT NULL, type VARCHAR(255) NOT NULL, amount DOUBLE PRECISION NOT NULL, status VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_DB2CCC44A76ED395 ON user_transaction (user_id)');
        $this->addSql('CREATE INDEX IDX_DB2CCC4492348FD2 ON user_transaction (tariff_id)');
        $this->addSql('CREATE INDEX IDX_DB2CCC44913AEA17 ON user_transaction (announcement_id)');
        $this->addSql('ALTER TABLE announcement ADD CONSTRAINT FK_4DB9D91CA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE announcement ADD CONSTRAINT FK_4DB9D91C12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE announcement ADD CONSTRAINT FK_4DB9D91C1E4EB97C FOREIGN KEY (real_estate_id) REFERENCES real_estate (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE announcement ADD CONSTRAINT FK_4DB9D91CA694EDA2 FOREIGN KEY (user_car_id) REFERENCES user_car (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE announcement_access ADD CONSTRAINT FK_1EBC9D0FA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE announcement_access ADD CONSTRAINT FK_1EBC9D0F913AEA17 FOREIGN KEY (announcement_id) REFERENCES announcement (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE announcement_history ADD CONSTRAINT FK_DB1B2D81913AEA17 FOREIGN KEY (announcement_id) REFERENCES announcement (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE attribute_category_deal_type ADD CONSTRAINT FK_8B423A6012469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE attribute_category_deal_type ADD CONSTRAINT FK_8B423A60B6E62EFA FOREIGN KEY (attribute_id) REFERENCES attribute (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE category ADD CONSTRAINT FK_64C19C1727ACA70 FOREIGN KEY (parent_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE category_deal_type ADD CONSTRAINT FK_FDC3E0B612469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE click_transaction ADD CONSTRAINT FK_D664FBB44451456 FOREIGN KEY (user_transaction_id) REFERENCES user_transaction (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE file ADD CONSTRAINT FK_8C9F3610B03A8386 FOREIGN KEY (created_by_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE location ADD CONSTRAINT FK_5E9E89CB727ACA70 FOREIGN KEY (parent_id) REFERENCES location (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE moderation_history ADD CONSTRAINT FK_CF9BBD4913AEA17 FOREIGN KEY (announcement_id) REFERENCES announcement (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE moderation_history ADD CONSTRAINT FK_CF9BBD4D0AFA354 FOREIGN KEY (moderator_id) REFERENCES staff (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE partner_service ADD CONSTRAINT FK_2677F9CF9393F8FE FOREIGN KEY (partner_id) REFERENCES partner (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE partner_service ADD CONSTRAINT FK_2677F9CFED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE payme_transaction ADD CONSTRAINT FK_35F8096444451456 FOREIGN KEY (user_transaction_id) REFERENCES user_transaction (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE real_estate ADD CONSTRAINT FK_DE4E97A8A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE service_request ADD CONSTRAINT FK_F413DD03A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE service_request ADD CONSTRAINT FK_F413DD03D0AFA354 FOREIGN KEY (moderator_id) REFERENCES staff (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE service_request_item ADD CONSTRAINT FK_BF107701ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE service_request_item ADD CONSTRAINT FK_BF107701D42F8111 FOREIGN KEY (service_request_id) REFERENCES service_request (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE service_request_item ADD CONSTRAINT FK_BF1077019393F8FE FOREIGN KEY (partner_id) REFERENCES partner (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE suggestion ADD CONSTRAINT FK_DD80F31BA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE "user" ADD CONSTRAINT FK_8D93D6494DFE3A85 FOREIGN KEY (identification_id) REFERENCES identification (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_activity ADD CONSTRAINT FK_4CF9ED5AA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_car ADD CONSTRAINT FK_9C2B8716A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_device ADD CONSTRAINT FK_6C7DADB3A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_favorite ADD CONSTRAINT FK_88486AD9913AEA17 FOREIGN KEY (announcement_id) REFERENCES announcement (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_favorite ADD CONSTRAINT FK_88486AD9A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_service ADD CONSTRAINT FK_B99084D8A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_service ADD CONSTRAINT FK_B99084D8ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_tariff ADD CONSTRAINT FK_F1373B40A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_tariff ADD CONSTRAINT FK_F1373B4092348FD2 FOREIGN KEY (tariff_id) REFERENCES tariff (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_transaction ADD CONSTRAINT FK_DB2CCC44A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_transaction ADD CONSTRAINT FK_DB2CCC4492348FD2 FOREIGN KEY (tariff_id) REFERENCES tariff (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE user_transaction ADD CONSTRAINT FK_DB2CCC44913AEA17 FOREIGN KEY (announcement_id) REFERENCES announcement (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE announcement DROP CONSTRAINT FK_4DB9D91CA76ED395');
        $this->addSql('ALTER TABLE announcement DROP CONSTRAINT FK_4DB9D91C12469DE2');
        $this->addSql('ALTER TABLE announcement DROP CONSTRAINT FK_4DB9D91C1E4EB97C');
        $this->addSql('ALTER TABLE announcement DROP CONSTRAINT FK_4DB9D91CA694EDA2');
        $this->addSql('ALTER TABLE announcement_access DROP CONSTRAINT FK_1EBC9D0FA76ED395');
        $this->addSql('ALTER TABLE announcement_access DROP CONSTRAINT FK_1EBC9D0F913AEA17');
        $this->addSql('ALTER TABLE announcement_history DROP CONSTRAINT FK_DB1B2D81913AEA17');
        $this->addSql('ALTER TABLE attribute_category_deal_type DROP CONSTRAINT FK_8B423A6012469DE2');
        $this->addSql('ALTER TABLE attribute_category_deal_type DROP CONSTRAINT FK_8B423A60B6E62EFA');
        $this->addSql('ALTER TABLE category DROP CONSTRAINT FK_64C19C1727ACA70');
        $this->addSql('ALTER TABLE category_deal_type DROP CONSTRAINT FK_FDC3E0B612469DE2');
        $this->addSql('ALTER TABLE click_transaction DROP CONSTRAINT FK_D664FBB44451456');
        $this->addSql('ALTER TABLE file DROP CONSTRAINT FK_8C9F3610B03A8386');
        $this->addSql('ALTER TABLE location DROP CONSTRAINT FK_5E9E89CB727ACA70');
        $this->addSql('ALTER TABLE moderation_history DROP CONSTRAINT FK_CF9BBD4913AEA17');
        $this->addSql('ALTER TABLE moderation_history DROP CONSTRAINT FK_CF9BBD4D0AFA354');
        $this->addSql('ALTER TABLE partner_service DROP CONSTRAINT FK_2677F9CF9393F8FE');
        $this->addSql('ALTER TABLE partner_service DROP CONSTRAINT FK_2677F9CFED5CA9E6');
        $this->addSql('ALTER TABLE payme_transaction DROP CONSTRAINT FK_35F8096444451456');
        $this->addSql('ALTER TABLE real_estate DROP CONSTRAINT FK_DE4E97A8A76ED395');
        $this->addSql('ALTER TABLE service_request DROP CONSTRAINT FK_F413DD03A76ED395');
        $this->addSql('ALTER TABLE service_request DROP CONSTRAINT FK_F413DD03D0AFA354');
        $this->addSql('ALTER TABLE service_request_item DROP CONSTRAINT FK_BF107701ED5CA9E6');
        $this->addSql('ALTER TABLE service_request_item DROP CONSTRAINT FK_BF107701D42F8111');
        $this->addSql('ALTER TABLE service_request_item DROP CONSTRAINT FK_BF1077019393F8FE');
        $this->addSql('ALTER TABLE suggestion DROP CONSTRAINT FK_DD80F31BA76ED395');
        $this->addSql('ALTER TABLE "user" DROP CONSTRAINT FK_8D93D6494DFE3A85');
        $this->addSql('ALTER TABLE user_activity DROP CONSTRAINT FK_4CF9ED5AA76ED395');
        $this->addSql('ALTER TABLE user_car DROP CONSTRAINT FK_9C2B8716A76ED395');
        $this->addSql('ALTER TABLE user_device DROP CONSTRAINT FK_6C7DADB3A76ED395');
        $this->addSql('ALTER TABLE user_favorite DROP CONSTRAINT FK_88486AD9913AEA17');
        $this->addSql('ALTER TABLE user_favorite DROP CONSTRAINT FK_88486AD9A76ED395');
        $this->addSql('ALTER TABLE user_service DROP CONSTRAINT FK_B99084D8A76ED395');
        $this->addSql('ALTER TABLE user_service DROP CONSTRAINT FK_B99084D8ED5CA9E6');
        $this->addSql('ALTER TABLE user_tariff DROP CONSTRAINT FK_F1373B40A76ED395');
        $this->addSql('ALTER TABLE user_tariff DROP CONSTRAINT FK_F1373B4092348FD2');
        $this->addSql('ALTER TABLE user_transaction DROP CONSTRAINT FK_DB2CCC44A76ED395');
        $this->addSql('ALTER TABLE user_transaction DROP CONSTRAINT FK_DB2CCC4492348FD2');
        $this->addSql('ALTER TABLE user_transaction DROP CONSTRAINT FK_DB2CCC44913AEA17');
        $this->addSql('DROP TABLE announcement');
        $this->addSql('DROP TABLE announcement_access');
        $this->addSql('DROP TABLE announcement_history');
        $this->addSql('DROP TABLE attribute');
        $this->addSql('DROP TABLE attribute_category_deal_type');
        $this->addSql('DROP TABLE banner');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE category_deal_type');
        $this->addSql('DROP TABLE click_transaction');
        $this->addSql('DROP TABLE currency_rate');
        $this->addSql('DROP TABLE file');
        $this->addSql('DROP TABLE identification');
        $this->addSql('DROP TABLE location');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE moderation_history');
        $this->addSql('DROP TABLE onboarding');
        $this->addSql('DROP TABLE otp');
        $this->addSql('DROP TABLE partner');
        $this->addSql('DROP TABLE partner_service');
        $this->addSql('DROP TABLE payme_transaction');
        $this->addSql('DROP TABLE real_estate');
        $this->addSql('DROP TABLE refresh_tokens');
        $this->addSql('DROP TABLE service');
        $this->addSql('DROP TABLE service_request');
        $this->addSql('DROP TABLE service_request_item');
        $this->addSql('DROP TABLE staff');
        $this->addSql('DROP TABLE suggestion');
        $this->addSql('DROP TABLE tariff');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE user_activity');
        $this->addSql('DROP TABLE user_car');
        $this->addSql('DROP TABLE user_device');
        $this->addSql('DROP TABLE user_favorite');
        $this->addSql('DROP TABLE user_service');
        $this->addSql('DROP TABLE user_tariff');
        $this->addSql('DROP TABLE user_transaction');
    }
}
