-- =================================================
-- -------------------------- control webvimark ----------------
-- =================================================


-- ----------------------------
-- Table structure for auditlog
-- ----------------------------
DROP TABLE IF EXISTS `auditlog`;
CREATE TABLE `auditlog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `model` varchar(255) COLLATE latin1_spanish_ci DEFAULT NULL,
  `action` varchar(255) COLLATE latin1_spanish_ci DEFAULT NULL,
  `old` text COLLATE latin1_spanish_ci,
  `new` text COLLATE latin1_spanish_ci,
  `at` timestamp NULL DEFAULT NULL,
  `by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=147 DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci COMMENT='tabla para registrar las ventas en el restaurant';



-- ----------------------------
-- Table structure for auth_assignment
-- ----------------------------
DROP TABLE IF EXISTS `auth_assignment`;
CREATE TABLE `auth_assignment`  (
  `item_name` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`item_name`, `user_id`) USING BTREE,
  INDEX `user_id`(`user_id`) USING BTREE,
  CONSTRAINT `auth_assignment_ibfk_1` FOREIGN KEY (`item_name`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_assignment_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of auth_assignment
-- ----------------------------
INSERT INTO `auth_assignment` VALUES ('Admin', 2, 1658905664);
INSERT INTO `auth_assignment` VALUES ('almacen', 11, 1658905813);
INSERT INTO `auth_assignment` VALUES ('calidad', 8, 1658905760);
INSERT INTO `auth_assignment` VALUES ('compras', 3, 1658905693);
INSERT INTO `auth_assignment` VALUES ('contabilidad', 5, 1658905717);
INSERT INTO `auth_assignment` VALUES ('direccion_general', 4, 1658905705);
INSERT INTO `auth_assignment` VALUES ('laboratorio', 9, 1658905770);
INSERT INTO `auth_assignment` VALUES ('laboratorio', 12, 1658905843);
INSERT INTO `auth_assignment` VALUES ('logistica', 10, 1658905803);
INSERT INTO `auth_assignment` VALUES ('mantenimiento', 15, 1665991611);
INSERT INTO `auth_assignment` VALUES ('produccion', 7, 1658905746);
INSERT INTO `auth_assignment` VALUES ('produccion', 13, 1658905858);
INSERT INTO `auth_assignment` VALUES ('recepcion', 14, 1658906112);
INSERT INTO `auth_assignment` VALUES ('recursos_humanos', 6, 1658905729);
INSERT INTO `auth_assignment` VALUES ('ventas', 16, 1658906998);


-- ----------------------------
-- Table structure for auth_item
-- ----------------------------
DROP TABLE IF EXISTS `auth_item`;
CREATE TABLE `auth_item`  (
  `name` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `type` int(11) NOT NULL,
  `description` text CHARACTER SET utf8 COLLATE utf8_general_ci,
  `rule_name` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `data` text CHARACTER SET utf8 COLLATE utf8_general_ci,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  `group_code` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`name`) USING BTREE,
  INDEX `rule_name`(`rule_name`) USING BTREE,
  INDEX `idx-auth_item-type`(`type`) USING BTREE,
  INDEX `fk_auth_item_group_code`(`group_code`) USING BTREE,
  CONSTRAINT `auth_item_ibfk_1` FOREIGN KEY (`rule_name`) REFERENCES `auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_auth_item_group_code` FOREIGN KEY (`group_code`) REFERENCES `auth_item_group` (`code`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of auth_item
-- ----------------------------
INSERT INTO `auth_item` VALUES ('/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//controller', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//crud', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//extension', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//form', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//model', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('//module', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/*', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/agendar-entrada-parametros', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/agregar-parametro-dinamico', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/agregar-parametro-form', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/bulk-delete', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/crear-parametro', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/create', 3, NULL, NULL, NULL, 1672126549, 1672126549, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/create-evidencia', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/delete', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/delete-evidencia', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/detalle', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/evidencias', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/firmar-analizado', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/firmar-revisado', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/guardar-firma-analizado', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/guardar-firma-revisado', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/imprimir-reporte', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/index', 3, NULL, NULL, NULL, 1672126549, 1672126549, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/index-entrada', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/index-parametro', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/obtener-datos', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/update', 3, NULL, NULL, NULL, 1672126549, 1672126549, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/update-evidencia', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/view', 3, NULL, NULL, NULL, 1672126549, 1672126549, NULL);
INSERT INTO `auth_item` VALUES ('/analisis/view-evidencia', 3, NULL, NULL, NULL, 1672797801, 1672797801, NULL);
INSERT INTO `auth_item` VALUES ('/asset/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/asset/compress', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/asset/template', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/cache/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/cache/flush', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/cache/flush-all', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/cache/flush-schema', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/cache/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/*', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/archivos', 3, NULL, NULL, NULL, 1672948729, 1672948729, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/bulk-delete', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/create', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/delete', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/departamentos', 3, NULL, NULL, NULL, 1672948729, 1672948729, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/eliminarimagen', 3, NULL, NULL, NULL, 1672948729, 1672948729, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/guardarimagen', 3, NULL, NULL, NULL, 1672948729, 1672948729, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/index', 3, NULL, NULL, NULL, 1670876085, 1670876085, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/mis-archivos', 3, NULL, NULL, NULL, 1672948729, 1672948729, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/update', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/calidad/view', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-documento/*', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-documento/bulk-delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-documento/create', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-documento/delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-documento/index', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-documento/update', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-documento/view', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-producto/*', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-producto/bulk-delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-producto/create', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-producto/delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-producto/index', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-producto/update', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/cat-tipo-producto/view', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/cat-unidad-parametro/*', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-unidad-parametro/bulk-delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-unidad-parametro/create', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-unidad-parametro/delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-unidad-parametro/index', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-unidad-parametro/update', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cat-unidad-parametro/view', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/centro-costos/*', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/centro-costos/bulk-delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/centro-costos/create', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/centro-costos/delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/centro-costos/index', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/centro-costos/update', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/centro-costos/view', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/clientes/*', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/clientes/bulk-delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/clientes/create', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/clientes/delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/clientes/index', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/clientes/update', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/clientes/view', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/configuracion/*', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/configuracion/bulk-delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/configuracion/create', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/configuracion/delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/configuracion/index', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/configuracion/update', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/configuracion/view', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/*', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/bulk-delete', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/create', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/delete', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/firmar-enterado', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/guardar-firmar-enterado', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/index', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/marcar-visto-aviso', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/marcar-visto-aviso-correo', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/update', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/view', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/control-ventas/view2', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/*', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/agregar-concepto', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/bulk-delete', 3, NULL, NULL, NULL, 1672948728, 1672948728, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/create', 3, NULL, NULL, NULL, 1672948728, 1672948728, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/delete', 3, NULL, NULL, NULL, 1672948728, 1672948728, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/detalle', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/index', 3, NULL, NULL, NULL, 1672948729, 1672948729, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/seguimiento', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/update', 3, NULL, NULL, NULL, 1672948728, 1672948728, NULL);
INSERT INTO `auth_item` VALUES ('/cuentas-por-combrar/view', 3, NULL, NULL, NULL, 1672948728, 1672948728, NULL);
INSERT INTO `auth_item` VALUES ('/departamentos/*', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/departamentos/bulk-delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/departamentos/create', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/departamentos/delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/departamentos/index', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/departamentos/update', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/departamentos/view', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-comprobante/*', 3, NULL, NULL, NULL, 1672953837, 1672953837, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-comprobante/bulk-delete', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-comprobante/create', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-comprobante/delete', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-comprobante/index', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-comprobante/update', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-comprobante/view', 3, NULL, NULL, NULL, 1672953838, 1672953838, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-factura/*', 3, NULL, NULL, NULL, 1672953836, 1672953836, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-factura/bulk-delete', 3, NULL, NULL, NULL, 1672953837, 1672953837, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-factura/create', 3, NULL, NULL, NULL, 1672953837, 1672953837, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-factura/delete', 3, NULL, NULL, NULL, 1672953837, 1672953837, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-factura/index', 3, NULL, NULL, NULL, 1672953837, 1672953837, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-factura/update', 3, NULL, NULL, NULL, 1672953837, 1672953837, NULL);
INSERT INTO `auth_item` VALUES ('/detalle-factura/view', 3, NULL, NULL, NULL, 1672953837, 1672953837, NULL);
INSERT INTO `auth_item` VALUES ('/detalles-ventas/*', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/detalles-ventas/bulk-delete', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/detalles-ventas/create', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/detalles-ventas/delete', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/detalles-ventas/index', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/detalles-ventas/update', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/detalles-ventas/view', 3, NULL, NULL, NULL, 1673165679, 1673165679, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/*', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/agendar-entrada-parametros', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/agregar-parametro-form', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/bulk-delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/crear-parametro', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/create', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/eliminar-tr-parametros', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/imprimir-reporte', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/index', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/index-parametro', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/update', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/documentos/view', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/*', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/agregar-productos-form', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/bulk-delete', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/create', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/delete', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/imprimir-reporte', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/index', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/index-oc', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/index-producto', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/requerimiento-rellenar-productos', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/update', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/entradas/view', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/*', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/bulk-delete', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/create', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/delete', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/evento-finalizar-oc', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/facturas-comprobantes', 3, NULL, NULL, NULL, 1672953836, 1672953836, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/guardar-finalizar-oc', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/index', 3, NULL, NULL, NULL, 1670876084, 1670876084, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/index-oc', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/update', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/view', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/facturacion/view2', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/fixture/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/fixture/load', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/fixture/unload', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gii/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gii/default/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gii/default/action', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gii/default/diff', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gii/default/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gii/default/preview', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gii/default/view', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/gridview/*', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/gridview/export/*', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/gridview/export/download', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/hello/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/hello/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/help/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/help/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/*', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/agendar-entrada-productos', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/bulk-delete', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/cambiar-ubicacion', 3, NULL, NULL, NULL, 1670876083, 1670876083, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/crear-producto', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/create', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/delete', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/index', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/index-producto', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/update', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/inventario/view', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/ivas/*', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ivas/bulk-delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ivas/create', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ivas/delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ivas/index', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ivas/update', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ivas/view', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/*', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/agenda', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/agenda-agregar', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/agenda-anular', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/agenda-editar-fechas', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/agenda-obtener', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/agregar', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/anular', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/confirmar', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/editar-fechas', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/firmar-confirmar-junta', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/firmar-junta-enterado', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/guardar-firma-confirmar-junta', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/guardar-firma-enterado-junta', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/imprimir-reporte', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/index', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/obtener', 3, NULL, NULL, NULL, 1672797800, 1672797800, NULL);
INSERT INTO `auth_item` VALUES ('/juntas/update', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/message/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/message/config', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/message/extract', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/create', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/down', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/history', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/mark', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/new', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/redo', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/to', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/migrate/up', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/monedas/*', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/monedas/bulk-delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/monedas/create', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/monedas/delete', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/monedas/index', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/monedas/update', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/monedas/view', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras-ventas/*', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras-ventas/bulk-delete', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras-ventas/create', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras-ventas/delete', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras-ventas/index', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras-ventas/update', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras-ventas/view', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/*', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/agregar-productos-form', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/bulk-delete', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/create', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/delete', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/firmar-autorizar-orden-compra', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/firmar-general-orden-compra', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/firmar-solicitud-orden-compra', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/guardar-firma-autorizar', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/guardar-firma-general-orden-compra', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/guardar-firma-solicitud', 3, NULL, NULL, NULL, 1672126548, 1672126548, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/imprimir-reporte', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/index', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/index-producto', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/index-requisicion', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/requisicion-rellenar-productos', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/update', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/view', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/ordenes-compras/view2', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/parametros/*', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/parametros/bulk-delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/parametros/create', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/parametros/delete', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/parametros/index', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/parametros/update', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/parametros/view', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/productos/*', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/productos/bulk-delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/productos/create', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/productos/delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/productos/index', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/productos/update', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/productos/view', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/proveedores/*', 3, NULL, NULL, NULL, 1670876081, 1670876081, NULL);
INSERT INTO `auth_item` VALUES ('/proveedores/bulk-delete', 3, NULL, NULL, NULL, 1670876081, 1670876081, NULL);
INSERT INTO `auth_item` VALUES ('/proveedores/create', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/proveedores/delete', 3, NULL, NULL, NULL, 1670876081, 1670876081, NULL);
INSERT INTO `auth_item` VALUES ('/proveedores/index', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/proveedores/update', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/proveedores/view', 3, NULL, NULL, NULL, 1670876082, 1670876082, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/*', 3, NULL, NULL, NULL, 1672850395, 1672850395, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/agregar-productos-form', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/bulk-delete', 3, NULL, NULL, NULL, 1672850395, 1672850395, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/create', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/delete', 3, NULL, NULL, NULL, 1672850395, 1672850395, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/detalle', 3, NULL, NULL, NULL, 1672850395, 1672850395, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/firmar-autorizar-remision', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/firmar-enviar-remision', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/guardar-firma-autorizar-remision', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/guardar-firma-enviar-remision', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/guardar-notificar-remision-entregada', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/imprimir-reporte', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/index', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/index-producto', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/notificar-entregada-remision', 3, NULL, NULL, NULL, 1672948727, 1672948727, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/seguimiento', 3, NULL, NULL, NULL, 1672850395, 1672850395, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/update', 3, NULL, NULL, NULL, 1672850395, 1672850395, NULL);
INSERT INTO `auth_item` VALUES ('/remisiones/view', 3, NULL, NULL, NULL, 1672850396, 1672850396, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones-ventas/*', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones-ventas/bulk-delete', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones-ventas/create', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones-ventas/delete', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones-ventas/index', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones-ventas/update', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones-ventas/view', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/*', 3, NULL, NULL, NULL, 1665696168, 1665696168, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/agendar-entrada-productos', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/agregar-productos-form', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/bulk-delete', 3, NULL, NULL, NULL, 1665696168, 1665696168, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/cancelar-requisicion', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/crear-producto', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/create', 3, NULL, NULL, NULL, 1665696168, 1665696168, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/delete', 3, NULL, NULL, NULL, 1665696168, 1665696168, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/eliminar-tr-productos', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/firmar-autorizar-requisicion', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/firmar-conformidad-requisicion', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/firmar-solicitud-requisicion', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/guardar-autorizar', 3, NULL, NULL, NULL, 1671391781, 1671391781, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/guardar-firma-autorizar', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/guardar-firma-conformidad', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/guardar-firma-solicitud', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/imprimir-reporte', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/index', 3, NULL, NULL, NULL, 1665696168, 1665696168, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/index-producto', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/index-requerimiento', 3, NULL, NULL, NULL, 1672126547, 1672126547, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/index-solicitud-almacen', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/marcar-compra-requisicion', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/requerimiento-rellenar-productos', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/solicitud-almacen-rellenar-productos', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/update', 3, NULL, NULL, NULL, 1665696168, 1665696168, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/view', 3, NULL, NULL, NULL, 1665696168, 1665696168, NULL);
INSERT INTO `auth_item` VALUES ('/requisiciones/view2', 3, NULL, NULL, NULL, 1673165678, 1673165678, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/*', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/agregar-productos-form', 3, NULL, NULL, NULL, 1670876081, 1670876081, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/bulk-delete', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/create', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/delete', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/imprimir-reporte', 3, NULL, NULL, NULL, 1670876081, 1670876081, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/index', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/index-producto', 3, NULL, NULL, NULL, 1670876081, 1670876081, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/update', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/salidas/view', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/site/*', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/site/captcha', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/site/enviar-correo-default', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/site/error', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/site/index', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/site/login', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/site/logout', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/site/resumen', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/site/resumen-detalle', 3, NULL, NULL, NULL, 1673165677, 1673165677, NULL);
INSERT INTO `auth_item` VALUES ('/site/verificar-avisos-header', 3, NULL, NULL, NULL, 1664346711, 1664346711, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/*', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/agendar-entrada-productos', 3, NULL, NULL, NULL, 1665695891, 1665695891, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/agregar-productos-form', 3, NULL, NULL, NULL, 1665695891, 1665695891, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/bulk-delete', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/crear-producto', 3, NULL, NULL, NULL, 1665695891, 1665695891, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/create', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/delete', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/eliminar-tr-productos', 3, NULL, NULL, NULL, 1665695890, 1665695890, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/entregado-muestra-almacen', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/enviar-almacen', 3, NULL, NULL, NULL, 1665695890, 1665695890, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/enviar-muestra-almacen', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/guardar-entregado-muestra-almacen', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/guardar-enviar-muestra-almacen', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/guardar-firma-almacen', 3, NULL, NULL, NULL, 1665695890, 1665695890, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/guardar-firma-almacen-validacion', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/imprimir-reporte', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/index', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/index-producto', 3, NULL, NULL, NULL, 1665695891, 1665695891, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/index-requerimiento', 3, NULL, NULL, NULL, 1665695891, 1665695891, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/requerimiento-rellenar-productos', 3, NULL, NULL, NULL, 1665695891, 1665695891, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/update', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/validado-almacen', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/verificar-existencias-productos', 3, NULL, NULL, NULL, 1669706521, 1669706521, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-almacen/view', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/*', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/agendar-entrada-productos', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/agregar-productos-form', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/agregar-tipo-documento-form', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/bulk-delete', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/crear-producto', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/create', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/delete', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/enviar-laboratorio', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/guardar-firma-laboratorio', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/guardar-firma-recebido-laboratorio', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/imprimir-reporte', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/index', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/index-producto', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/index-requerimiento', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/index-tipo-documento', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/recebido-laboratorio', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/requerimiento-rellenar-productos', 3, NULL, NULL, NULL, 1672797799, 1672797799, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/update', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-laboratorio/view', 3, NULL, NULL, NULL, 1659507609, 1659507609, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/*', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/agendar-entrada-productos', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/agregar-productos-form', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/bulk-delete', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/crear-producto', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/create', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/delete', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/enviar-logistica', 3, NULL, NULL, NULL, 1672850394, 1672850394, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/guardar-notificar-logistica', 3, NULL, NULL, NULL, 1672850394, 1672850394, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/guardar-notificar-recebido-logistica', 3, NULL, NULL, NULL, 1672850394, 1672850394, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/index', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/index-producto', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/index-requerimiento', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/recebido-logistica', 3, NULL, NULL, NULL, 1672850394, 1672850394, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/requerimiento-rellenar-productos', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/update', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/solicitudes-logistica/view', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/tipo-proveedores/*', 3, NULL, NULL, NULL, 1672797797, 1672797797, NULL);
INSERT INTO `auth_item` VALUES ('/tipo-proveedores/bulk-delete', 3, NULL, NULL, NULL, 1672797797, 1672797797, NULL);
INSERT INTO `auth_item` VALUES ('/tipo-proveedores/create', 3, NULL, NULL, NULL, 1672797797, 1672797797, NULL);
INSERT INTO `auth_item` VALUES ('/tipo-proveedores/delete', 3, NULL, NULL, NULL, 1672797797, 1672797797, NULL);
INSERT INTO `auth_item` VALUES ('/tipo-proveedores/index', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/tipo-proveedores/update', 3, NULL, NULL, NULL, 1672797797, 1672797797, NULL);
INSERT INTO `auth_item` VALUES ('/tipo-proveedores/view', 3, NULL, NULL, NULL, 1672797798, 1672797798, NULL);
INSERT INTO `auth_item` VALUES ('/unidades/*', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/unidades/bulk-delete', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/unidades/create', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/unidades/delete', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/unidades/index', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/unidades/update', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/unidades/view', 3, NULL, NULL, NULL, 1659507608, 1659507608, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/bulk-activate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/bulk-deactivate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/bulk-delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/create', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/grid-page-size', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/grid-sort', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/toggle-attribute', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/update', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth-item-group/view', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/captcha', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/change-own-password', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/confirm-email', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/confirm-email-receive', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/confirm-registration-email', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/login', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/logout', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/password-recovery', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/password-recovery-receive', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/auth/registration', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/bulk-activate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/bulk-deactivate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/bulk-delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/create', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/grid-page-size', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/grid-sort', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/refresh-routes', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/set-child-permissions', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/set-child-routes', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/toggle-attribute', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/update', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/permission/view', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/bulk-activate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/bulk-deactivate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/bulk-delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/create', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/grid-page-size', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/grid-sort', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/set-child-permissions', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/set-child-roles', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/toggle-attribute', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/update', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/role/view', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-permission/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-permission/set', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-permission/set-roles', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/bulk-activate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/bulk-deactivate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/bulk-delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/create', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/grid-page-size', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/grid-sort', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/toggle-attribute', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/update', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user-visit-log/view', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/*', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/bulk-activate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/bulk-deactivate', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/bulk-delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/change-password', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/create', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/delete', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/delete2', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/grid-page-size', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/grid-sort', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/index', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/toggle-attribute', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/update', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-management/user/view', 3, NULL, NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('/user-visit-log/*', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/user-visit-log/bulk-delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/user-visit-log/create', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/user-visit-log/delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/user-visit-log/index', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/user-visit-log/update', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/user-visit-log/view', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/*', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/agendar-entrada', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/agendar-entrada-productos', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/agregar-productos-form', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/avances', 3, NULL, NULL, NULL, 1671391780, 1671391780, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/bulk-delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/crear-cliente', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/crear-producto', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/create', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/delete', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/eliminar-tr-productos', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/enviar-produccion', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/enviar-produccion-venta-error', 3, NULL, NULL, NULL, 1672126547, 1672126547, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/finalizar-req', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/guardar-finalizar-req', 3, NULL, NULL, NULL, 1672948726, 1672948726, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/guardar-firma-venta', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/guardar-produccion-venta-correcion', 3, NULL, NULL, NULL, 1672126547, 1672126547, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/imprimir-reporte', 3, NULL, NULL, NULL, 1659505516, 1659505516, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/index', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/index-cliente', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/index-producto', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/update', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('/ventas/view', 3, NULL, NULL, NULL, 1658906262, 1658906262, NULL);
INSERT INTO `auth_item` VALUES ('Admin', 1, 'Admin', NULL, NULL, 1426062189, 1426062189, NULL);
INSERT INTO `auth_item` VALUES ('almacen', 1, 'almacen', NULL, NULL, 1658905525, 1658905525, NULL);
INSERT INTO `auth_item` VALUES ('assignRolesToUsers', 2, 'Assign roles to users', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('bindUserToIp', 2, 'Bind user to IP', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('calidad', 1, 'calidad', NULL, NULL, 1658905436, 1658905436, NULL);
INSERT INTO `auth_item` VALUES ('changeOwnPassword', 2, 'Change own password', NULL, NULL, 1426062189, 1426062189, 'userCommonPermissions');
INSERT INTO `auth_item` VALUES ('changeUserPassword', 2, 'Change user password', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('commonPermission', 2, 'Common permission', NULL, NULL, 1426062188, 1426062188, NULL);
INSERT INTO `auth_item` VALUES ('compras', 1, 'compras', NULL, NULL, 1658905424, 1658905424, NULL);
INSERT INTO `auth_item` VALUES ('contabilidad', 1, 'contabilidad', NULL, NULL, 1658905489, 1658905489, NULL);
INSERT INTO `auth_item` VALUES ('createUsers', 2, 'Create users', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('deleteUsers', 2, 'Delete users', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('direccion_general', 1, 'direccion_general', NULL, NULL, 1658905544, 1658905544, NULL);
INSERT INTO `auth_item` VALUES ('editUserEmail', 2, 'Edit user email', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('editUsers', 2, 'Edit users', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('laboratorio', 1, 'laboratorio', NULL, NULL, 1658905506, 1658905506, NULL);
INSERT INTO `auth_item` VALUES ('laboratorio_aux', 1, 'laboratorio_aux', NULL, NULL, 1673166049, 1673166049, NULL);
INSERT INTO `auth_item` VALUES ('logistica', 1, 'logistica', NULL, NULL, 1658905516, 1658905516, NULL);
INSERT INTO `auth_item` VALUES ('mantenimiento', 1, 'mantenimiento', NULL, NULL, 1658906048, 1658906048, NULL);
INSERT INTO `auth_item` VALUES ('per_admin', 2, 'per_admin', NULL, NULL, 1665699048, 1665699048, 'global');
INSERT INTO `auth_item` VALUES ('per_almacen', 2, 'per_almacen', NULL, NULL, 1665695886, 1665695886, 'grupo_almacen');
INSERT INTO `auth_item` VALUES ('per_basico', 2, 'per_basico', NULL, NULL, 1658906520, 1658906520, 'global');
INSERT INTO `auth_item` VALUES ('per_calidad', 2, 'per_calidad', NULL, NULL, 1670876075, 1670876075, 'grupos_calidad');
INSERT INTO `auth_item` VALUES ('per_compras', 2, 'per_compras', NULL, NULL, 1665698140, 1665698140, 'grupo_compras');
INSERT INTO `auth_item` VALUES ('per_contabilidad', 2, 'per_contabilidad', NULL, NULL, 1670880090, 1670880090, 'grupos_contabilidad');
INSERT INTO `auth_item` VALUES ('per_laboratorio', 2, 'per_laboratorio', NULL, NULL, 1664346694, 1664346694, 'grupo_laboratorio');
INSERT INTO `auth_item` VALUES ('per_logistica', 2, 'per_logistica', NULL, NULL, 1665696433, 1665696433, 'grupo_logistica');
INSERT INTO `auth_item` VALUES ('per_mantenimiento', 2, 'per_mantenimiento', NULL, NULL, 1671520597, 1671520597, 'grupo_recepcion');
INSERT INTO `auth_item` VALUES ('per_produccion', 2, 'per_produccion', NULL, NULL, 1659507589, 1659507589, 'grupo_produccion');
INSERT INTO `auth_item` VALUES ('per_recepcion', 2, 'per_recepcion', NULL, NULL, 1671520785, 1671520785, 'grupo_recepcion');
INSERT INTO `auth_item` VALUES ('per_recursos_humanos', 2, 'per_recursos_humanos', NULL, NULL, 1671521044, 1671521044, 'grupo_recursos_humanos');
INSERT INTO `auth_item` VALUES ('per_ventas', 2, 'per_ventas', NULL, NULL, 1658906258, 1672126495, 'grupo_ventas');
INSERT INTO `auth_item` VALUES ('produccion', 1, 'produccion', NULL, NULL, 1658905497, 1658905497, NULL);
INSERT INTO `auth_item` VALUES ('recepcion', 1, 'recepcion', NULL, NULL, 1658906016, 1658906016, NULL);
INSERT INTO `auth_item` VALUES ('recursos_humanos', 1, 'recursos_humanos', NULL, NULL, 1658905552, 1658905552, NULL);
INSERT INTO `auth_item` VALUES ('ventas', 1, 'ventas', NULL, NULL, 1658905535, 1658905535, NULL);
INSERT INTO `auth_item` VALUES ('viewRegistrationIp', 2, 'View registration IP', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('viewUserEmail', 2, 'View user email', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('viewUserRoles', 2, 'View user roles', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('viewUsers', 2, 'View users', NULL, NULL, 1426062189, 1426062189, 'userManagement');
INSERT INTO `auth_item` VALUES ('viewVisitLog', 2, 'View visit log', NULL, NULL, 1426062189, 1426062189, 'userManagement');

-- ----------------------------
-- Table structure for auth_item_child
-- ----------------------------
DROP TABLE IF EXISTS `auth_item_child`;
CREATE TABLE `auth_item_child`  (
  `parent` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `child` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`parent`, `child`) USING BTREE,
  INDEX `child`(`child`) USING BTREE,
  CONSTRAINT `auth_item_child_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_item_child_ibfk_2` FOREIGN KEY (`child`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of auth_item_child
-- ----------------------------
INSERT INTO `auth_item_child` VALUES ('Admin', 'changeOwnPassword');
INSERT INTO `auth_item_child` VALUES ('Admin', 'changeUserPassword');
INSERT INTO `auth_item_child` VALUES ('Admin', 'createUsers');
INSERT INTO `auth_item_child` VALUES ('Admin', 'deleteUsers');
INSERT INTO `auth_item_child` VALUES ('Admin', 'editUsers');
INSERT INTO `auth_item_child` VALUES ('Admin', 'per_admin');
INSERT INTO `auth_item_child` VALUES ('Admin', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('Admin', 'viewUsers');
INSERT INTO `auth_item_child` VALUES ('almacen', 'per_almacen');
INSERT INTO `auth_item_child` VALUES ('almacen', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('assignRolesToUsers', '/user-management/user-permission/set');
INSERT INTO `auth_item_child` VALUES ('assignRolesToUsers', '/user-management/user-permission/set-roles');
INSERT INTO `auth_item_child` VALUES ('assignRolesToUsers', 'viewUserRoles');
INSERT INTO `auth_item_child` VALUES ('assignRolesToUsers', 'viewUsers');
INSERT INTO `auth_item_child` VALUES ('calidad', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('calidad', 'per_calidad');
INSERT INTO `auth_item_child` VALUES ('changeOwnPassword', '/user-management/auth/change-own-password');
INSERT INTO `auth_item_child` VALUES ('changeUserPassword', '/user-management/user/change-password');
INSERT INTO `auth_item_child` VALUES ('changeUserPassword', 'viewUsers');
INSERT INTO `auth_item_child` VALUES ('compras', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('compras', 'per_compras');
INSERT INTO `auth_item_child` VALUES ('contabilidad', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('contabilidad', 'per_contabilidad');
INSERT INTO `auth_item_child` VALUES ('createUsers', '/user-management/user/create');
INSERT INTO `auth_item_child` VALUES ('createUsers', 'viewUsers');
INSERT INTO `auth_item_child` VALUES ('deleteUsers', '/user-management/user/bulk-delete');
INSERT INTO `auth_item_child` VALUES ('deleteUsers', '/user-management/user/delete');
INSERT INTO `auth_item_child` VALUES ('deleteUsers', 'viewUsers');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'changeUserPassword');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'createUsers');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'deleteUsers');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'editUserEmail');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'editUsers');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'per_admin');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'viewUsers');
INSERT INTO `auth_item_child` VALUES ('direccion_general', 'viewVisitLog');
INSERT INTO `auth_item_child` VALUES ('editUserEmail', 'viewUserEmail');
INSERT INTO `auth_item_child` VALUES ('editUsers', '/user-management/user/bulk-activate');
INSERT INTO `auth_item_child` VALUES ('editUsers', '/user-management/user/bulk-deactivate');
INSERT INTO `auth_item_child` VALUES ('editUsers', '/user-management/user/update');
INSERT INTO `auth_item_child` VALUES ('editUsers', 'viewUsers');
INSERT INTO `auth_item_child` VALUES ('laboratorio', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('laboratorio', 'per_laboratorio');
INSERT INTO `auth_item_child` VALUES ('laboratorio_aux', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('laboratorio_aux', 'per_laboratorio');
INSERT INTO `auth_item_child` VALUES ('logistica', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('logistica', 'per_logistica');
INSERT INTO `auth_item_child` VALUES ('mantenimiento', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('mantenimiento', 'per_mantenimiento');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/analisis/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/cat-tipo-documento/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/cat-tipo-producto/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/cat-unidad-parametro/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/centro-costos/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/clientes/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/configuracion/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/cuentas-por-combrar/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/departamentos/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/documentos/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/entradas/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/facturacion/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/inventario/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/ivas/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/monedas/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/parametros/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/proveedores/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/remisiones/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/salidas/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/site/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/solicitudes-almacen/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/solicitudes-laboratorio/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/solicitudes-logistica/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/tipo-proveedores/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/user-visit-log/*');
INSERT INTO `auth_item_child` VALUES ('per_admin', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/cat-tipo-documento/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/cat-tipo-producto/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/centro-costos/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/departamentos/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/entradas/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/inventario/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/ivas/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/monedas/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/proveedores/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/salidas/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/site/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/solicitudes-almacen/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_almacen', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_basico', '/site/*');
INSERT INTO `auth_item_child` VALUES ('per_basico', '/user-management/auth/login');
INSERT INTO `auth_item_child` VALUES ('per_basico', '/user-management/auth/logout');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/cat-tipo-documento/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/cat-unidad-parametro/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/documentos/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/parametros/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_calidad', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/cat-tipo-producto/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/centro-costos/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/departamentos/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/facturacion/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/ivas/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/monedas/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/proveedores/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/site/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_compras', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/centro-costos/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/cuentas-por-combrar/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/departamentos/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/detalle-comprobante/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/detalle-factura/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/detalles-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/facturacion/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/ivas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/monedas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/ordenes-compras-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/proveedores/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/remisiones/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/requisiciones-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_contabilidad', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/analisis/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/cat-tipo-documento/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/cat-unidad-parametro/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/documentos/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/parametros/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/solicitudes-laboratorio/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_laboratorio', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/remisiones/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/site/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/solicitudes-logistica/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_logistica', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_mantenimiento', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_mantenimiento', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_mantenimiento', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_mantenimiento', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_mantenimiento', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_mantenimiento', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_mantenimiento', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/analisis/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/clientes/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/departamentos/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/entradas/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/inventario/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/remisiones/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/salidas/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/site/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/solicitudes-almacen/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/solicitudes-laboratorio/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/solicitudes-logistica/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_produccion', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/clientes/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/documentos/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_recepcion', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('per_recursos_humanos', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_recursos_humanos', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_recursos_humanos', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_recursos_humanos', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_recursos_humanos', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_recursos_humanos', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_recursos_humanos', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/calidad/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/clientes/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/control-ventas/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/juntas/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/ordenes-compras/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/productos/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/requisiciones/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/site/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/unidades/*');
INSERT INTO `auth_item_child` VALUES ('per_ventas', '/ventas/*');
INSERT INTO `auth_item_child` VALUES ('produccion', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('produccion', 'per_produccion');
INSERT INTO `auth_item_child` VALUES ('recepcion', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('recepcion', 'per_recepcion');
INSERT INTO `auth_item_child` VALUES ('recepcion', 'per_recursos_humanos');
INSERT INTO `auth_item_child` VALUES ('recursos_humanos', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('recursos_humanos', 'per_recursos_humanos');
INSERT INTO `auth_item_child` VALUES ('ventas', 'per_basico');
INSERT INTO `auth_item_child` VALUES ('ventas', 'per_ventas');
INSERT INTO `auth_item_child` VALUES ('viewUsers', '/user-management/user/grid-page-size');
INSERT INTO `auth_item_child` VALUES ('viewUsers', '/user-management/user/index');
INSERT INTO `auth_item_child` VALUES ('viewUsers', '/user-management/user/view');
INSERT INTO `auth_item_child` VALUES ('viewVisitLog', '/user-management/user-visit-log/grid-page-size');
INSERT INTO `auth_item_child` VALUES ('viewVisitLog', '/user-management/user-visit-log/index');
INSERT INTO `auth_item_child` VALUES ('viewVisitLog', '/user-management/user-visit-log/view');

-- ----------------------------
-- Table structure for auth_item_group
-- ----------------------------
DROP TABLE IF EXISTS `auth_item_group`;
CREATE TABLE `auth_item_group`  (
  `code` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`code`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of auth_item_group
-- ----------------------------
INSERT INTO `auth_item_group` VALUES ('global', 'global', 1658906213, 1658906213);
INSERT INTO `auth_item_group` VALUES ('grupos_calidad', 'grupos_calidad', 1670875944, 1670875944);
INSERT INTO `auth_item_group` VALUES ('grupos_contabilidad', 'grupos_contabilidad', 1670876000, 1670876000);
INSERT INTO `auth_item_group` VALUES ('grupo_almacen', 'grupo_almacen', 1659507346, 1659507346);
INSERT INTO `auth_item_group` VALUES ('grupo_compras', 'grupo_compras', 1659507525, 1659507525);
INSERT INTO `auth_item_group` VALUES ('grupo_laboratorio', 'grupo_laboratorio', 1659507472, 1659507495);
INSERT INTO `auth_item_group` VALUES ('grupo_logistica', 'grupo_logistica', 1659507456, 1659507456);
INSERT INTO `auth_item_group` VALUES ('grupo_mantenimiento', 'grupo_mantenimiento', 1671520546, 1671520546);
INSERT INTO `auth_item_group` VALUES ('grupo_produccion', 'grupo_produccion', 1659507329, 1659507329);
INSERT INTO `auth_item_group` VALUES ('grupo_recepcion', 'grupo_recepcion', 1671520507, 1671520507);
INSERT INTO `auth_item_group` VALUES ('grupo_recursos_humanos', 'grupo_recursos_humanos', 1671520488, 1671520488);
INSERT INTO `auth_item_group` VALUES ('grupo_ventas', 'grupo_ventas', 1672126478, 1672126478);
INSERT INTO `auth_item_group` VALUES ('userCommonPermissions', 'User common permission', 1426062189, 1426062189);
INSERT INTO `auth_item_group` VALUES ('userManagement', 'User management', 1426062189, 1426062189);

-- ----------------------------
-- Table structure for auth_rule
-- ----------------------------
DROP TABLE IF EXISTS `auth_rule`;
CREATE TABLE `auth_rule`  (
  `name` varchar(64) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `data` text CHARACTER SET utf8 COLLATE utf8_general_ci,
  `created_at` int(11) DEFAULT NULL,
  `updated_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`name`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;





-- ----------------------------
-- Table structure for user
-- ----------------------------
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `auth_key` varchar(32) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `confirmation_token` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `superadmin` smallint(1) DEFAULT 0,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `registration_ip` varchar(15) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `bind_to_ip` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `email` varchar(128) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `email_confirmed` smallint(1) NOT NULL DEFAULT 0,
  `id_usuario` int(11) DEFAULT NULL,
  `firma_establecida` varchar(2) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'NO',
  `ruta_firma` text CHARACTER SET utf8 COLLATE utf8_general_ci,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id_usuario`(`id_usuario`) USING BTREE,
  CONSTRAINT `user_id_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 17 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of user
-- ----------------------------
INSERT INTO `user` VALUES (1, 'superadmin', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$MhlYe12xkGFnSeK0sO2up.Y9kAD9Ct6JS1i9VLP7YAqd1dFsSylz2', NULL, 1, 1, 1426062188, 1426062188, NULL, NULL, NULL, 0, 32, 'NO', NULL);
INSERT INTO `user` VALUES (2, 'admin@vertab.com', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$wu7kut4Mo50UM/ZGw1KVkuMhIW.yHHLrYeVDZdWoRSeLa1dMYKopq', NULL, 1, 0, 1426062188, 1658903238, NULL, '', NULL, 0, 32, 'NO', NULL);
INSERT INTO `user` VALUES (3, 'c.degyves@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$QLeR.M3o5jov7jHPokO.guzbhgUNraDPGnK9GZ5Pr98AKYzUnm2F6', NULL, 1, 0, 1426062188, 1658903409, NULL, '', NULL, 0, 33, 'NO', NULL);
INSERT INTO `user` VALUES (4, 'j.antonio@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$DlSbbWoPzyn7sLOA8gPpu.Xve3aM7z30f.bbgskggG/uhpGt/XWMS', NULL, 1, 0, 1426062188, 1658903448, NULL, '', NULL, 0, 34, 'NO', NULL);
INSERT INTO `user` VALUES (5, 'a.castaneda@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$gh/8rf2RictsN1ah2ODpZu3o1CG6JckXBkjnrp/DyW2CTAQXqy4LS', NULL, 1, 0, 1426062188, 1658903500, NULL, '', NULL, 0, 35, 'NO', NULL);
INSERT INTO `user` VALUES (6, 'y.murillo@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$Sc2etQnKmVw51ditKEoUN.RZZoDlLQNqtYh1tGCrhJ5mV/f1CbMmK', NULL, 1, 0, 1426062188, 1658903518, NULL, '', NULL, 0, 36, 'NO', NULL);
INSERT INTO `user` VALUES (7, 'e.rodriguez@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$4ZYV3XXQtPhXiMGSgrtTNOciBT93RIYaplrhUrCJITDRgJqxYrDjS', NULL, 1, 0, 1426062188, 1658903541, NULL, '', NULL, 0, 37, 'NO', NULL);
INSERT INTO `user` VALUES (8, 'c.montejo@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$QvKs5a1.HKgrQrJsU5icp.H2WeIAt9geR0OH2N.ObDE/Vip4RzYCm', NULL, 1, 0, 1426062188, 1658903572, NULL, '', NULL, 0, 38, 'NO', NULL);
INSERT INTO `user` VALUES (9, 'yara.garcia@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$q0tDaM2Lt.WiP5K8ya1x3ewlyq7gj2YYk8jV0gYENm.4qqoRyHENq', NULL, 1, 0, 1426062188, 1658903603, NULL, '', NULL, 0, 39, 'NO', NULL);
INSERT INTO `user` VALUES (10, 'g.naranjo@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$Kp0QWz44mN1/QNLFjJq.U.l951.Q8gtO8jDoaRfGoXCtERH7NrCTS', NULL, 1, 0, 1426062188, 1658903650, NULL, '', NULL, 0, 40, 'NO', NULL);
INSERT INTO `user` VALUES (11, 's.perez@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$VD9TGX/NixErCDXdj4dnnuLNyPkU1ondo.EkWb.Sr83qluoYZvUp6', NULL, 1, 0, 1426062188, 1658903674, NULL, '', NULL, 0, 41, 'NO', NULL);
INSERT INTO `user` VALUES (12, 'laboratorio@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$O9AqnYhdAJVwxjtFQwVuyu/dJN7O72c7ADWZeIXlLG1VRCT872.yO', NULL, 1, 0, 1426062188, 1658903703, NULL, '', NULL, 0, 42, 'NO', NULL);
INSERT INTO `user` VALUES (13, 'e.diaz@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$ZvFboJxatZHUixBumBLaq.6iRB9V2Bach5a6zF/hoJe3QCYiYjL9K', NULL, 1, 0, 1426062188, 1658904259, NULL, '', NULL, 0, 43, 'NO', NULL);
INSERT INTO `user` VALUES (14, 'contacto@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$So42SSNBqH26NRl2Egc1GuRM0tsvU5w7EPr7EB2OwhpZTRQKCCmwy', NULL, 1, 0, 1426062188, 1658904481, NULL, '', NULL, 0, 46, 'NO', NULL);
INSERT INTO `user` VALUES (15, 'mantenimiento@vertab.com.mx', 'kz2px152FAWlkHbkZoCiXgBAd-S8SSjF', '$2y$13$KHx.KYLF3UX9DyVezmz5veBgVvVqICp6B76UWIFRRiCd0X//9zeve', NULL, 1, 0, 1426062188, 1658904615, NULL, '', NULL, 0, 47, 'NO', NULL);
-- INSERT INTO `user` VALUES (16, 'vetas@vertab.com.mx', 'SnzSHNjrZ0Yl27AsViqeFJ4VlKkPMvQx', '$2y$13$oPr/9PZgpnXhwXNeCqSYoOgXFM.IubK3ro.FazLbPqFDyWMcJeSWq', NULL, 1, 0, 1658906919, 1658906998, '::1', '', NULL, 0, 49, 'NO', NULL);



-- =================================================
-- -------------------------- fin control webvimark ----------------
-- =================================================



-- -- ----------------------------
-- -- Table structure for user_visit_log
-- -- ----------------------------
DROP TABLE IF EXISTS `user_visit_log`;
CREATE TABLE `user_visit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `token` varchar(255) NOT NULL,
  `ip` varchar(15) NOT NULL,
  `language` char(2) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `visit_time` int(11) NOT NULL,
  `browser` varchar(30) DEFAULT NULL,
  `os` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_visit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8;


ALTER TABLE `usuarios` ADD COLUMN `cargo`  text NULL AFTER `status`;

-- INSERT INTO usuarios (nombre,email,telefono,password,id_departamento,foto,id_permiso,status,cargo) VALUES 
-- ('Juan José Antonio Zúñiga','vetas@vertab.com.mx',NULL,'ventas',13,NULL,NULL,1,'Gerente de Ventas');