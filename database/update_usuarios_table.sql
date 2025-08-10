-- Add missing columns to tbl_usuarios
ALTER TABLE `tbl_usuarios`
ADD COLUMN `usu_rol` VARCHAR(20) NOT NULL DEFAULT 'usuario' AFTER `usu_password`,
ADD COLUMN `usu_estado` TINYINT(1) NOT NULL DEFAULT 1 AFTER `usu_rol`,
ADD COLUMN `fecha_creacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP() AFTER `usu_estado`,
ADD COLUMN `fecha_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP() AFTER `fecha_creacion`;

-- Update existing users with default values for the new columns
UPDATE `tbl_usuarios` 
SET 
    `usu_rol` = 'usuario',
    `usu_estado` = 1,
    `fecha_creacion` = CURRENT_TIMESTAMP()
WHERE `usu_rol` IS NULL;

-- Add any other necessary indexes
ALTER TABLE `tbl_usuarios`
ADD INDEX `idx_usu_rol` (`usu_rol`),
ADD INDEX `idx_usu_estado` (`usu_estado`);

-- Show the updated table structure
DESCRIBE `tbl_usuarios`;
