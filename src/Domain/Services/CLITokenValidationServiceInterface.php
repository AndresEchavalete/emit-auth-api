<?php

namespace SlimSeed\Domain\Services;

/**
 * Interfaz del servicio de validación de tokens del CLI
 * Define el contrato para la validación de tokens del CLI de facturación
 */
interface CLITokenValidationServiceInterface
{
    /**
     * Valida un token del CLI
     * 
     * @param string $token Token a validar
     * @param string $version Versión del CLI
     * @param int $timestamp Timestamp de la petición
     * @param string $platform Plataforma del sistema operativo
     * @param string $ipAddress Dirección IP del cliente
     * @param string $userAgent User-Agent del cliente
     * 
     * @return array Resultado de la validación con 'authorized' y 'message'
     */
    public function validateToken(
        string $token,
        string $version,
        int $timestamp,
        string $platform,
        string $ipAddress,
        string $userAgent
    ): array;

    /**
     * Valida los datos de entrada del CLI
     * 
     * @param array $data Datos de entrada
     * 
     * @return bool True si los datos son válidos
     */
    public function validateInputData(array $data): bool;

    /**
     * Obtiene estadísticas de uso de un token
     * 
     * @param string $token Token a consultar
     * 
     * @return array Estadísticas del token
     */
    public function getTokenStatistics(string $token): array;
}
