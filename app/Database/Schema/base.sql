-- Esquema base de RUCMA (solo estructura, sin datos). Generado desde rucma2.
-- Lo ejecuta la migracion 2026-11-30-000001_EsquemaBase; es idempotente.

CREATE TABLE IF NOT EXISTS `tbl_categoria` (
  `idCategoria` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('A','I') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  PRIMARY KEY (`idCategoria`),
  UNIQUE KEY `uq_categoria_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_certificado_historial` (
  `idHistorial` int NOT NULL AUTO_INCREMENT,
  `idCertificado` int NOT NULL,
  `accion` enum('CREACION','MODIFICACION','ANULACION','REVOCACION','REEMISION') COLLATE utf8mb4_unicode_ci NOT NULL,
  `campo_modificado` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valor_anterior` text COLLATE utf8mb4_unicode_ci,
  `valor_nuevo` text COLLATE utf8mb4_unicode_ci,
  `idUsuario` int DEFAULT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idHistorial`),
  KEY `fk_hist_certificado` (`idCertificado`),
  KEY `fk_hist_usuario` (`idUsuario`),
  CONSTRAINT `fk_hist_certificado` FOREIGN KEY (`idCertificado`) REFERENCES `tbl_certificados` (`idCertificado`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_hist_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `tbl_users` (`idUser`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_certificados` (
  `idCertificado` int NOT NULL AUTO_INCREMENT,
  `idEstudiante` int NOT NULL,
  `idOficina` int DEFAULT NULL,
  `idCurso` int NOT NULL,
  `idModalidad` int DEFAULT NULL,
  `idCategoria` int DEFAULT NULL,
  `idUsuarioEmisor` int DEFAULT NULL COMMENT 'Quien registro/emitio el certificado',
  `nombreCursoEmitido` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombreCursoIngesEmitido` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nivelSTCWEmitido` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imoEmitido` decimal(20,6) DEFAULT NULL,
  `reglasEmitidas` text COLLATE utf8mb4_unicode_ci,
  `reglasIngesEmitidas` text COLLATE utf8mb4_unicode_ci,
  `horasEmitidas` decimal(5,1) DEFAULT NULL,
  `modalidadEmitida` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `categoriaEmitida` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lugarEntrega` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duracion` decimal(5,1) DEFAULT NULL,
  `fechaInicio` date DEFAULT NULL,
  `fechaFinal` date DEFAULT NULL,
  `fechaEmision` date DEFAULT NULL,
  `fechaExpiracion` date DEFAULT NULL,
  `codigo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hashcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'salt usado para el hashcode',
  `estado` enum('E','C','A','R') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'E' COMMENT 'Emitido, Cancelado, Anulado, Revocado',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idCertificado`),
  UNIQUE KEY `uq_certificado_hashcode` (`hashcode`),
  UNIQUE KEY `uq_certificado_codigo` (`codigo`),
  KEY `fk_cert_estudiante` (`idEstudiante`),
  KEY `fk_cert_curso` (`idCurso`),
  KEY `fk_cert_modalidad` (`idModalidad`),
  KEY `fk_cert_categoria` (`idCategoria`),
  KEY `fk_cert_usuario` (`idUsuarioEmisor`),
  KEY `idx_cert_fecha_emision` (`fechaEmision`),
  KEY `fk_cert_oficina` (`idOficina`),
  CONSTRAINT `fk_cert_categoria` FOREIGN KEY (`idCategoria`) REFERENCES `tbl_categoria` (`idCategoria`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_cert_curso` FOREIGN KEY (`idCurso`) REFERENCES `tbl_cursos` (`idCurso`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_cert_estudiante` FOREIGN KEY (`idEstudiante`) REFERENCES `tbl_estudiantes` (`idEstudiante`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_cert_modalidad` FOREIGN KEY (`idModalidad`) REFERENCES `tbl_modalidad` (`idModalidad`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_cert_oficina` FOREIGN KEY (`idOficina`) REFERENCES `tbl_oficina` (`idOficina`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_cert_usuario` FOREIGN KEY (`idUsuarioEmisor`) REFERENCES `tbl_users` (`idUser`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_curso_categoria_horas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idCurso` int NOT NULL,
  `idCategoria` int NOT NULL,
  `horas` decimal(5,1) NOT NULL DEFAULT '0.0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_curso_categoria` (`idCurso`,`idCategoria`),
  KEY `fk_cch_categoria` (`idCategoria`),
  CONSTRAINT `fk_cch_categoria` FOREIGN KEY (`idCategoria`) REFERENCES `tbl_categoria` (`idCategoria`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_cch_curso` FOREIGN KEY (`idCurso`) REFERENCES `tbl_cursos` (`idCurso`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_cursos` (
  `idCurso` int NOT NULL AUTO_INCREMENT,
  `idOficina` int DEFAULT NULL,
  `idModalidad` int DEFAULT NULL,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombreIngles` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nivelSTCW` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reglas` text COLLATE utf8mb4_unicode_ci,
  `reglasIngles` text COLLATE utf8mb4_unicode_ci,
  `fechaIni` date DEFAULT NULL,
  `fechaFin` date DEFAULT NULL,
  `fechaCreacion` date DEFAULT NULL,
  `imo` decimal(20,6) DEFAULT NULL,
  `estado` enum('A','I','C') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idCurso`),
  KEY `fk_curso_modalidad` (`idModalidad`),
  KEY `fk_curso_oficina` (`idOficina`),
  KEY `idx_curso_oficina_codigo` (`idOficina`,`codigo`),
  CONSTRAINT `fk_curso_modalidad` FOREIGN KEY (`idModalidad`) REFERENCES `tbl_modalidad` (`idModalidad`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_curso_oficina` FOREIGN KEY (`idOficina`) REFERENCES `tbl_oficina` (`idOficina`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_estudiantes` (
  `idEstudiante` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dni` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `idPais` int DEFAULT NULL COMMENT 'Pais que emite el documento de identidad',
  `nacionalidad` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fechaNac` date DEFAULT NULL,
  `lugarNac` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sexo` enum('M','F') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idEstudiante`),
  UNIQUE KEY `uq_estudiante_dni_pais` (`dni`,`idPais`),
  KEY `fk_estudiante_pais` (`idPais`),
  CONSTRAINT `fk_estudiante_pais` FOREIGN KEY (`idPais`) REFERENCES `tbl_pais` (`idPais`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_modalidad` (
  `idModalidad` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('A','I') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  PRIMARY KEY (`idModalidad`),
  UNIQUE KEY `uq_modalidad_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_oficina` (
  `idOficina` int NOT NULL AUTO_INCREMENT,
  `idPais` int NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefijoCodigo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `idPlantillaCertificado` int DEFAULT NULL,
  `flag` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('A','I') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  PRIMARY KEY (`idOficina`),
  KEY `fk_oficina_pais` (`idPais`),
  KEY `fk_oficina_plantilla` (`idPlantillaCertificado`),
  CONSTRAINT `fk_oficina_pais` FOREIGN KEY (`idPais`) REFERENCES `tbl_pais` (`idPais`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_oficina_plantilla` FOREIGN KEY (`idPlantillaCertificado`) REFERENCES `tbl_plantillas_certificado` (`idPlantilla`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_pais` (
  `idPais` int NOT NULL AUTO_INCREMENT,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flag` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('A','I') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  PRIMARY KEY (`idPais`),
  UNIQUE KEY `uq_pais_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_permisos` (
  `idPermiso` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`idPermiso`),
  UNIQUE KEY `uq_permiso_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_plantillas_certificado` (
  `idPlantilla` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `titulo` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marco` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logoIzq` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logoDer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firma` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firma2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('A','I') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `encabezado` text COLLATE utf8mb4_unicode_ci COMMENT 'HTML del encabezado (instituciones/contacto)',
  `textoLegal` text COLLATE utf8mb4_unicode_ci,
  `textoResolucion` text COLLATE utf8mb4_unicode_ci,
  `textoCertifica` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `textoDocumento` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `textoCompleto` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipoDetalle` enum('india','india_pde','india_assessment','panama_omi','panama_no_omi','grecia') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'india',
  `firmaNombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firmaCargo` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firmaNombre2` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firmaCargo2` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `textoVersion` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `layout` json DEFAULT NULL COMMENT 'Posiciones (%) de cada elemento del certificado',
  PRIMARY KEY (`idPlantilla`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_rol_permisos` (
  `idRolPermiso` int NOT NULL AUTO_INCREMENT,
  `idRol` int NOT NULL,
  `idPermiso` int NOT NULL,
  PRIMARY KEY (`idRolPermiso`),
  UNIQUE KEY `uq_rol_permiso` (`idRol`,`idPermiso`),
  KEY `fk_rp_permiso` (`idPermiso`),
  CONSTRAINT `fk_rp_permiso` FOREIGN KEY (`idPermiso`) REFERENCES `tbl_permisos` (`idPermiso`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rp_rol` FOREIGN KEY (`idRol`) REFERENCES `tbl_roles` (`idRol`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_roles` (
  `idRol` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('A','I') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  PRIMARY KEY (`idRol`),
  UNIQUE KEY `uq_rol_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_secuencias` (
  `idSecuencia` int NOT NULL AUTO_INCREMENT,
  `tipo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `idOficina` int DEFAULT NULL,
  `prefijo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anio` smallint DEFAULT NULL,
  `consecutivo` int NOT NULL DEFAULT '0',
  `longitud` tinyint NOT NULL DEFAULT '6',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idSecuencia`),
  UNIQUE KEY `uq_secuencia_tipo_oficina_anio` (`tipo`,`idOficina`,`anio`),
  KEY `fk_secuencia_oficina` (`idOficina`),
  CONSTRAINT `fk_secuencia_oficina` FOREIGN KEY (`idOficina`) REFERENCES `tbl_oficina` (`idOficina`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_user_roles` (
  `idUserRol` int NOT NULL AUTO_INCREMENT,
  `idUser` int NOT NULL,
  `idRol` int NOT NULL,
  `asignado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idUserRol`),
  UNIQUE KEY `uq_user_rol` (`idUser`,`idRol`),
  KEY `fk_userrol_rol` (`idRol`),
  CONSTRAINT `fk_userrol_rol` FOREIGN KEY (`idRol`) REFERENCES `tbl_roles` (`idRol`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_userrol_user` FOREIGN KEY (`idUser`) REFERENCES `tbl_users` (`idUser`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_users` (
  `idUser` int NOT NULL AUTO_INCREMENT,
  `idOficina` int DEFAULT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apellido` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `usuario` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('A','I','B') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  `ultimo_acceso` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idUser`),
  UNIQUE KEY `uq_user_correo` (`correo`),
  UNIQUE KEY `uq_user_usuario` (`usuario`),
  KEY `fk_user_oficina` (`idOficina`),
  CONSTRAINT `fk_user_oficina` FOREIGN KEY (`idOficina`) REFERENCES `tbl_oficina` (`idOficina`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
