ALTER TABLE stations ADD COLUMN IF NOT EXISTS address VARCHAR(255) NULL AFTER name_en;
ALTER TABLE stations ADD COLUMN IF NOT EXISTS map_url VARCHAR(500) NULL AFTER services;
CREATE INDEX idx_stations_status_region ON stations(status, region);
CREATE INDEX idx_stations_city ON stations(city);
CREATE INDEX idx_units_status_category ON leasing_units(status, category);
CREATE INDEX idx_units_station ON leasing_units(station_id);
