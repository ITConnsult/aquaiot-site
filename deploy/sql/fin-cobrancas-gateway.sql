-- AquaIOT v2 — Gateway Asaas em fin_cobrancas (executar uma vez na base da app)
-- Após aplicar: configurar ASAAS_API_KEY e opcionalmente ASAAS_API_URL no .env

ALTER TABLE fin_cobrancas
  ADD COLUMN gateway_provider VARCHAR(32) NULL DEFAULT NULL,
  ADD COLUMN gateway_payment_id VARCHAR(64) NULL DEFAULT NULL,
  ADD COLUMN gateway_pix_copia TEXT NULL,
  ADD COLUMN gateway_boleto_url VARCHAR(1024) NULL,
  ADD COLUMN gateway_invoice_url VARCHAR(1024) NULL,
  ADD COLUMN gateway_criado_em DATETIME NULL DEFAULT NULL;
