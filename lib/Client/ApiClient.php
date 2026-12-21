<?php
declare(strict_types=1);
/**
 * ApiClient
 * PHP version 8.1
 *
 * @category Class
 * @package  BhrSdk\Client
 * @author   BambooHR
 * @link     https://www.bamboohr.com/api/documentation/
 */

namespace BhrSdk\Client;

use BhrSdk\Configuration;
use BhrSdk\Client\Auth\TokenManager;
use BhrSdk\Client\Auth\BambooHRTokenRefreshProvider;
use BhrSdk\Client\Middleware\OAuth2Middleware;
use BhrSdk\Client\Middleware\RequestIdMiddleware;
use BhrSdk\Client\Logger\LoggerInterface;
use BhrSdk\Client\Logger\SecureLogger;
use BhrSdk\HeaderSelector;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\HandlerStack;

/**
 * ApiClient provides a fluent interface for configuring and using the BambooHR SDK
 *
 * This class wraps the auto-generated SDK classes to provide a cleaner, more
 * intuitive interface for authentication and configuration.
 *
 * @category Class
 * @package  BhrSdk\Client
 * @author   BambooHR
 * @link     https://www.bamboohr.com/api/documentation/
 */
class ApiClient {
	private Configuration $config;
	private ?ClientInterface $httpClient = null;
	private ?AuthBuilder $authBuilder = null;
	private LoggerInterface $logger;
	private ?HeaderSelector $headerSelector = null;
	private int $hostIndex = 0;
	private ?TokenManager $tokenManager = null;
	private ?BambooHRTokenRefreshProvider $refreshProvider = null;

	/**
	 * Initialize RequestIdMiddleware for request ID tracking
	 *
	 * @return void
	 */
	private function initializeRequestIdMiddleware(): void {
		// Set logger for RequestIdMiddleware (for debugging purposes)
		RequestIdMiddleware::setLogger($this->logger);

		// Ensure the RequestIdMiddleware is initialized and reset
		RequestIdMiddleware::resetRequestId();

		$this->log('debug', 'RequestIdMiddleware initialized', [
			'middleware_status' => 'Initialized and reset'
		]);
	}

	/**
	 * Constructor
	 *
	 * @param AuthBuilder|null     $authBuilder Optional authentication builder
	 * @param LoggerInterface|null $logger Optional logger instance
	 */
	public function __construct(
		?AuthBuilder $authBuilder = null,
		?LoggerInterface $logger = null
	) {
		$this->config = new Configuration();
		$this->authBuilder = $authBuilder;
		// Always initialize logger - use disabled logger if none provided
		$this->logger = $logger ?? new SecureLogger(false);
	}

	/**
	 * Configure authentication using an API key (recommended)
	 *
	 * @param string $apiKey Your BambooHR API key
	 * @return self
	 */
	public function withApiKey(string $apiKey): self {
		if ($this->authBuilder === null) {
			$this->authBuilder = new AuthBuilder();
		}
		$this->authBuilder->withApiKey($apiKey);

		$this->log('debug', 'Configured API key authentication');

		return $this;
	}

	/**
	 * Configure authentication using OAuth token
	 *
	 * @param string $token Your OAuth access token
	 * @return self
	 */
	public function withOAuth(string $token): self {
		if ($this->authBuilder === null) {
			$this->authBuilder = new AuthBuilder();
		}
		$this->authBuilder->withOAuth($token);

		$this->log('debug', 'Configured OAuth authentication');

		return $this;
	}

	/**
	 * Configure authentication using OAuth with automatic token refresh
	 *
	 * @param string   $accessToken Your OAuth access token
	 * @param string   $refreshToken Your OAuth refresh token
	 * @param string   $clientId Your OAuth client ID
	 * @param string   $clientSecret Your OAuth client secret
	 * @param int|null $expiresIn Number of seconds until access token expires (optional)
	 * @return self
	 */
	public function withOAuthRefresh(
		string $accessToken,
		string $refreshToken,
		string $clientId,
		string $clientSecret,
		?int $expiresIn = null
	): self {
		if ($this->authBuilder === null) {
			$this->authBuilder = new AuthBuilder();
		}
		$this->authBuilder->withOAuthRefresh(
			$accessToken,
			$refreshToken,
			$clientId,
			$clientSecret,
			$expiresIn
		);

		$this->log('debug', 'Configured OAuth with automatic refresh', [
			'has_expiry' => $expiresIn !== null
		]);

		return $this;
	}

	/**
	 * Set a callback to be invoked when OAuth tokens are refreshed
	 *
	 * The callback receives four parameters:
	 * 1. string $newAccessToken
	 * 2. string|null $newRefreshToken
	 * 3. string $oldAccessToken
	 * 4. string|null $oldRefreshToken
	 *
	 * @param callable $callback Function to call on token refresh
	 * @return self
	 */
	public function onTokenRefresh(callable $callback): self {
		if ($this->authBuilder === null) {
			$this->authBuilder = new AuthBuilder();
		}
		$this->authBuilder->onTokenRefresh($callback);

		$this->log('debug', 'Token refresh callback registered');

		return $this;
	}

	/**
	 * Set the company subdomain
	 *
	 * @param string $domain Your company's BambooHR subdomain (e.g., 'acme' for acme.bamboohr.com)
	 * @return self
	 */
	public function forCompany(string $domain): self {
		$this->config->setHost("https://{$domain}.bamboohr.com");

		$this->log('debug', 'Set company domain', ['domain' => $domain]);

		return $this;
	}

	/**
	 * Set a custom host URL
	 *
	 * @param string $host Full host URL (e.g., 'https://custom.bamboohr.com')
	 * @return self
	 */
	public function withHost(string $host): self {
		$this->config->setHost($host);
		return $this;
	}

	/**
	 * Configure the number of retries for failed requests
	 *
	 * @param int $retries Number of retries (0-5)
	 * @return self
	 */
	public function withRetries(int $retries): self {
		$this->config->setRetries($retries);
		return $this;
	}

	/**
	 * Enable debug mode
	 *
	 * @param bool $debug Whether to enable debug mode
	 * @return self
	 */
	public function withDebug(bool $debug = true): self {
		$this->config->setDebug($debug);

		$this->log('debug', 'Debug mode ' . ($debug ? 'enabled' : 'disabled'));

		return $this;
	}

	/**
	 * Set a custom HTTP client
	 *
	 * @param ClientInterface $client Guzzle HTTP client instance
	 * @return self
	 */
	public function withHttpClient(ClientInterface $client): self {
		$this->httpClient = $client;

		$this->log('debug', 'Custom HTTP client configured');

		return $this;
	}

	/**
	 * Set a custom header selector
	 *
	 * @param HeaderSelector $selector Custom header selector instance
	 * @return self
	 */
	public function withHeaderSelector(HeaderSelector $selector): self {
		$this->headerSelector = $selector;

		$this->log('debug', 'Custom header selector configured');

		return $this;
	}

	/**
	 * Set the host index for API calls
	 *
	 * @param int $hostIndex Host index (0-based)
	 * @return self
	 */
	public function withHostIndex(int $hostIndex): self {
		$this->hostIndex = $hostIndex;

		$this->log('debug', 'Host index set', ['hostIndex' => $hostIndex]);

		return $this;
	}

	/**
	 * Enable logging with an optional custom logger
	 *
	 * @param LoggerInterface|null $logger Optional logger instance (defaults to SecureLogger)
	 * @param string               $logLevel Log level (debug, info, warning, error)
	 * @return self
	 */
	public function withLogging(?LoggerInterface $logger = null, string $logLevel = 'info'): self {
		if ($logger === null) {
			$this->logger = new SecureLogger(true, $logLevel);
		} else {
			$this->logger = $logger;
		}

		$this->log('info', 'Logging enabled', ['level' => $logLevel]);

		return $this;
	}

	/**
	 * Finalize configuration and prepare for API usage
	 *
	 * @return self
	 * @throws \InvalidArgumentException if configuration is invalid
	 */
	public function build(): self {
		$this->log('info', 'Building API client configuration');

		// Validate and apply authentication
		if ($this->authBuilder !== null && $this->authBuilder->isConfigured()) {
			$this->authBuilder->applyTo($this->config);

			// Initialize OAuth refresh if configured
			if ($this->authBuilder->hasOAuthRefresh()) {
				$this->setupOAuthRefresh();
			}

			// Log sanitized auth info
			$authInfo = $this->getSanitizedAuthInfo();
			$this->log('info', 'Authentication configured', $authInfo);
		}

		// Validate the final configuration
		$this->validateConfiguration();

		// Initialize RequestIdMiddleware
		$this->initializeRequestIdMiddleware();
		$this->log('debug', 'Request ID middleware initialized');

		$this->log('info', 'API client built successfully');

		return $this;
	}

	/**
	 * Get an instance of a specific API class
	 *
	 * @template T
	 * @param class-string<T> $apiClass Fully qualified API class name (e.g., \BhrSdk\Api\EmployeesApi::class)
	 * @return T Instance of the requested API class
	 * @throws \InvalidArgumentException if the API class doesn't exist
	 */
	public function getApi(string $apiClass) {
		if (!class_exists($apiClass)) {
			$this->log('error', 'API class not found', ['class' => $apiClass]);
			throw new \InvalidArgumentException("API class '{$apiClass}' does not exist");
		}

		// Create HTTP client if not provided
		if ($this->httpClient === null) {
			// Make sure RequestIdMiddleware is initialized
			$this->initializeRequestIdMiddleware();

			$stack = HandlerStack::create();

			// Add request ID middleware handler
			$stack->push(function (callable $handler) {
				return function ($request, array $options) use ($handler) {
					// Create a sendRequest callable that unwraps Guzzle promises
					$sendRequest = function ($req, $opts) use ($handler) {
						$promise = $handler($req, $opts);
						// Wait for the promise to resolve and return the response
						return $promise->wait();
					};

					// Let middleware handle the request (returns ResponseInterface)
					$response = RequestIdMiddleware::handle($sendRequest, $request, null, $options);

					// Wrap response back in a promise for Guzzle
					return \GuzzleHttp\Promise\Create::promiseFor($response);
				};
			});

			$this->httpClient = new Client(['handler' => $stack]);
		}

		$this->log('debug', 'Creating API instance', ['class' => $apiClass]);

		// Pass all configuration to API class
		return new $apiClass(
			$this->httpClient,
			$this->config,
			$this->headerSelector,
			$this->hostIndex,
			$this->logger
		);
	}

	/**
	 * Get the underlying Configuration object
	 *
	 * @return Configuration
	 */
	public function getConfiguration(): Configuration {
		return $this->config;
	}

	// --- BEGIN GENERATED ACCESSORS ---
	// Generated by scripts/sync_accessors.php from .openapi-generator/FILES.
	// Do not edit by hand — run `make sync-accessors` instead. Hand-written
	// accessors (e.g. manual()) belong BELOW the END marker.

	/**
	 * Convenience method to get AccountInformationApi instance
	 *
	 * @return \BhrSdk\Api\AccountInformationApi
	 */
	public function accountInformation(): \BhrSdk\Api\AccountInformationApi {
		return $this->getApi(\BhrSdk\Api\AccountInformationApi::class);
	}

	/**
	 * Convenience method to get AlertsApi instance
	 *
	 * @return \BhrSdk\Api\AlertsApi
	 */
	public function alerts(): \BhrSdk\Api\AlertsApi {
		return $this->getApi(\BhrSdk\Api\AlertsApi::class);
	}

	/**
	 * Convenience method to get ApplicantTrackingApi instance
	 *
	 * @return \BhrSdk\Api\ApplicantTrackingApi
	 */
	public function applicantTracking(): \BhrSdk\Api\ApplicantTrackingApi {
		return $this->getApi(\BhrSdk\Api\ApplicantTrackingApi::class);
	}

	/**
	 * Convenience method to get BenefitsApi instance
	 *
	 * @return \BhrSdk\Api\BenefitsApi
	 */
	public function benefits(): \BhrSdk\Api\BenefitsApi {
		return $this->getApi(\BhrSdk\Api\BenefitsApi::class);
	}

	/**
	 * Convenience method to get CalendarEventsApi instance
	 *
	 * @return \BhrSdk\Api\CalendarEventsApi
	 */
	public function calendarEvents(): \BhrSdk\Api\CalendarEventsApi {
		return $this->getApi(\BhrSdk\Api\CalendarEventsApi::class);
	}

	/**
	 * Convenience method to get ChangeTrackingApi instance
	 *
	 * @return \BhrSdk\Api\ChangeTrackingApi
	 */
	public function changeTracking(): \BhrSdk\Api\ChangeTrackingApi {
		return $this->getApi(\BhrSdk\Api\ChangeTrackingApi::class);
	}

	/**
	 * Convenience method to get CompanyApi instance
	 *
	 * @return \BhrSdk\Api\CompanyApi
	 */
	public function company(): \BhrSdk\Api\CompanyApi {
		return $this->getApi(\BhrSdk\Api\CompanyApi::class);
	}

	/**
	 * Convenience method to get CompanyFilesApi instance
	 *
	 * @return \BhrSdk\Api\CompanyFilesApi
	 */
	public function companyFiles(): \BhrSdk\Api\CompanyFilesApi {
		return $this->getApi(\BhrSdk\Api\CompanyFilesApi::class);
	}

	/**
	 * Convenience method to get CompanyProfileApi instance
	 *
	 * @return \BhrSdk\Api\CompanyProfileApi
	 */
	public function companyProfile(): \BhrSdk\Api\CompanyProfileApi {
		return $this->getApi(\BhrSdk\Api\CompanyProfileApi::class);
	}

	/**
	 * Convenience method to get CompensationApi instance
	 *
	 * @return \BhrSdk\Api\CompensationApi
	 */
	public function compensation(): \BhrSdk\Api\CompensationApi {
		return $this->getApi(\BhrSdk\Api\CompensationApi::class);
	}

	/**
	 * Convenience method to get CompensationBenchmarkingApi instance
	 *
	 * @return \BhrSdk\Api\CompensationBenchmarkingApi
	 */
	public function compensationBenchmarking(): \BhrSdk\Api\CompensationBenchmarkingApi {
		return $this->getApi(\BhrSdk\Api\CompensationBenchmarkingApi::class);
	}

	/**
	 * Convenience method to get CompensationPlanningApi instance
	 *
	 * @return \BhrSdk\Api\CompensationPlanningApi
	 */
	public function compensationPlanning(): \BhrSdk\Api\CompensationPlanningApi {
		return $this->getApi(\BhrSdk\Api\CompensationPlanningApi::class);
	}

	/**
	 * Convenience method to get CustomFieldsApi instance
	 *
	 * @return \BhrSdk\Api\CustomFieldsApi
	 */
	public function customFields(): \BhrSdk\Api\CustomFieldsApi {
		return $this->getApi(\BhrSdk\Api\CustomFieldsApi::class);
	}

	/**
	 * Convenience method to get CustomReportsApi instance
	 *
	 * @return \BhrSdk\Api\CustomReportsApi
	 */
	public function customReports(): \BhrSdk\Api\CustomReportsApi {
		return $this->getApi(\BhrSdk\Api\CustomReportsApi::class);
	}

	/**
	 * Convenience method to get CustomTablesApi instance
	 *
	 * @return \BhrSdk\Api\CustomTablesApi
	 */
	public function customTables(): \BhrSdk\Api\CustomTablesApi {
		return $this->getApi(\BhrSdk\Api\CustomTablesApi::class);
	}

	/**
	 * Convenience method to get DatasetsApi instance
	 *
	 * @return \BhrSdk\Api\DatasetsApi
	 */
	public function datasets(): \BhrSdk\Api\DatasetsApi {
		return $this->getApi(\BhrSdk\Api\DatasetsApi::class);
	}

	/**
	 * Convenience method to get EmployeeFilesApi instance
	 *
	 * @return \BhrSdk\Api\EmployeeFilesApi
	 */
	public function employeeFiles(): \BhrSdk\Api\EmployeeFilesApi {
		return $this->getApi(\BhrSdk\Api\EmployeeFilesApi::class);
	}

	/**
	 * Convenience method to get EmployeeTablesApi instance
	 *
	 * @return \BhrSdk\Api\EmployeeTablesApi
	 */
	public function employeeTables(): \BhrSdk\Api\EmployeeTablesApi {
		return $this->getApi(\BhrSdk\Api\EmployeeTablesApi::class);
	}

	/**
	 * Convenience method to get EmployeeVerificationApi instance
	 *
	 * @return \BhrSdk\Api\EmployeeVerificationApi
	 */
	public function employeeVerification(): \BhrSdk\Api\EmployeeVerificationApi {
		return $this->getApi(\BhrSdk\Api\EmployeeVerificationApi::class);
	}

	/**
	 * Convenience method to get EmployeesApi instance
	 *
	 * @return \BhrSdk\Api\EmployeesApi
	 */
	public function employees(): \BhrSdk\Api\EmployeesApi {
		return $this->getApi(\BhrSdk\Api\EmployeesApi::class);
	}

	/**
	 * Convenience method to get FieldMetadataApi instance
	 *
	 * @return \BhrSdk\Api\FieldMetadataApi
	 */
	public function fieldMetadata(): \BhrSdk\Api\FieldMetadataApi {
		return $this->getApi(\BhrSdk\Api\FieldMetadataApi::class);
	}

	/**
	 * Convenience method to get GoalsApi instance
	 *
	 * @return \BhrSdk\Api\GoalsApi
	 */
	public function goals(): \BhrSdk\Api\GoalsApi {
		return $this->getApi(\BhrSdk\Api\GoalsApi::class);
	}

	/**
	 * Convenience method to get HolidaysApi instance
	 *
	 * @return \BhrSdk\Api\HolidaysApi
	 */
	public function holidays(): \BhrSdk\Api\HolidaysApi {
		return $this->getApi(\BhrSdk\Api\HolidaysApi::class);
	}

	/**
	 * Convenience method to get HoursApi instance
	 *
	 * @return \BhrSdk\Api\HoursApi
	 */
	public function hours(): \BhrSdk\Api\HoursApi {
		return $this->getApi(\BhrSdk\Api\HoursApi::class);
	}

	/**
	 * Convenience method to get LocationsApi instance
	 *
	 * @return \BhrSdk\Api\LocationsApi
	 */
	public function locations(): \BhrSdk\Api\LocationsApi {
		return $this->getApi(\BhrSdk\Api\LocationsApi::class);
	}

	/**
	 * Convenience method to get LoginApi instance
	 *
	 * @return \BhrSdk\Api\LoginApi
	 */
	public function login(): \BhrSdk\Api\LoginApi {
		return $this->getApi(\BhrSdk\Api\LoginApi::class);
	}

	/**
	 * Convenience method to get MealRestBreaksApi instance
	 *
	 * @return \BhrSdk\Api\MealRestBreaksApi
	 */
	public function mealRestBreaks(): \BhrSdk\Api\MealRestBreaksApi {
		return $this->getApi(\BhrSdk\Api\MealRestBreaksApi::class);
	}

	/**
	 * Convenience method to get OnboardingApi instance
	 *
	 * @return \BhrSdk\Api\OnboardingApi
	 */
	public function onboarding(): \BhrSdk\Api\OnboardingApi {
		return $this->getApi(\BhrSdk\Api\OnboardingApi::class);
	}

	/**
	 * Convenience method to get PayGradesBandsApi instance
	 *
	 * @return \BhrSdk\Api\PayGradesBandsApi
	 */
	public function payGradesBands(): \BhrSdk\Api\PayGradesBandsApi {
		return $this->getApi(\BhrSdk\Api\PayGradesBandsApi::class);
	}

	/**
	 * Convenience method to get PhotosApi instance
	 *
	 * @return \BhrSdk\Api\PhotosApi
	 */
	public function photos(): \BhrSdk\Api\PhotosApi {
		return $this->getApi(\BhrSdk\Api\PhotosApi::class);
	}

	/**
	 * Convenience method to get RecognitionSettingsApi instance
	 *
	 * @return \BhrSdk\Api\RecognitionSettingsApi
	 */
	public function recognitionSettings(): \BhrSdk\Api\RecognitionSettingsApi {
		return $this->getApi(\BhrSdk\Api\RecognitionSettingsApi::class);
	}

	/**
	 * Convenience method to get ReportsApi instance
	 *
	 * @return \BhrSdk\Api\ReportsApi
	 */
	public function reports(): \BhrSdk\Api\ReportsApi {
		return $this->getApi(\BhrSdk\Api\ReportsApi::class);
	}

	/**
	 * Convenience method to get SchedulingApi instance
	 *
	 * @return \BhrSdk\Api\SchedulingApi
	 */
	public function scheduling(): \BhrSdk\Api\SchedulingApi {
		return $this->getApi(\BhrSdk\Api\SchedulingApi::class);
	}

	/**
	 * Convenience method to get TimeOffApi instance
	 *
	 * @return \BhrSdk\Api\TimeOffApi
	 */
	public function timeOff(): \BhrSdk\Api\TimeOffApi {
		return $this->getApi(\BhrSdk\Api\TimeOffApi::class);
	}

	/**
	 * Convenience method to get TimeTrackingApi instance
	 *
	 * @return \BhrSdk\Api\TimeTrackingApi
	 */
	public function timeTracking(): \BhrSdk\Api\TimeTrackingApi {
		return $this->getApi(\BhrSdk\Api\TimeTrackingApi::class);
	}

	/**
	 * Convenience method to get TotalRewardsApi instance
	 *
	 * @return \BhrSdk\Api\TotalRewardsApi
	 */
	public function totalRewards(): \BhrSdk\Api\TotalRewardsApi {
		return $this->getApi(\BhrSdk\Api\TotalRewardsApi::class);
	}

	/**
	 * Convenience method to get TrainingApi instance
	 *
	 * @return \BhrSdk\Api\TrainingApi
	 */
	public function training(): \BhrSdk\Api\TrainingApi {
		return $this->getApi(\BhrSdk\Api\TrainingApi::class);
	}

	/**
	 * Convenience method to get WebhookEventsApi instance
	 *
	 * @return \BhrSdk\Api\WebhookEventsApi
	 */
	public function webhookEvents(): \BhrSdk\Api\WebhookEventsApi {
		return $this->getApi(\BhrSdk\Api\WebhookEventsApi::class);
	}

	/**
	 * Convenience method to get WebhooksApi instance
	 *
	 * @return \BhrSdk\Api\WebhooksApi
	 */
	public function webhooks(): \BhrSdk\Api\WebhooksApi {
		return $this->getApi(\BhrSdk\Api\WebhooksApi::class);
	}

	// --- END GENERATED ACCESSORS ---

	/**
	 * Convenience method to get ManualApi instance
	 *
	 * @return \BhrSdk\Api\ManualApi
	 */
	public function manual(): \BhrSdk\Api\ManualApi {
		return $this->getApi(\BhrSdk\Api\ManualApi::class);
	}

	/**
	 * Get the AuthBuilder instance (if used)
	 *
	 * @return AuthBuilder|null
	 */
	public function getAuthBuilder(): ?AuthBuilder {
		return $this->authBuilder;
	}

	/**
	 * Get sanitized authentication info for logging
	 *
	 * @return array<string, mixed>
	 */
	public function getSanitizedAuthInfo(): array {
		if ($this->authBuilder === null || !$this->authBuilder->isConfigured()) {
			return ['type' => 'none', 'configured' => false];
		}

		return $this->authBuilder->getSanitizedInfo();
	}

	/**
	 * Get the logger instance
	 *
	 * @return LoggerInterface|null
	 */
	public function getLogger(): ?LoggerInterface {
		return $this->logger;
	}

	/**
	 * Setup OAuth token refresh functionality
	 *
	 * Creates TokenManager and RefreshProvider when OAuth refresh is configured
	 *
	 * @return void
	 */
	private function setupOAuthRefresh(): void {
		if ($this->authBuilder === null) {
			return;
		}

		$refreshToken = $this->authBuilder->getRefreshToken();
		$clientId = $this->authBuilder->getClientId();
		$clientSecret = $this->authBuilder->getClientSecret();
		$expiresIn = $this->authBuilder->getExpiresIn();
		$accessToken = $this->config->getAccessToken();

		if ($refreshToken === null || $clientId === null || $clientSecret === null) {
			$this->log('warning', 'OAuth refresh configured but missing required parameters');
			return;
		}

		// Create TokenManager
		$this->tokenManager = new TokenManager(
			$accessToken,
			$refreshToken,
			$expiresIn,
			$this->authBuilder->getTokenRefreshCallback()
		);

		// Create RefreshProvider with API host
		$apiHost = $this->config->getHost();
		$this->refreshProvider = new BambooHRTokenRefreshProvider(
			$clientId,
			$clientSecret,
			$apiHost
		);

		// Create OAuth2 middleware and add it to HTTP client
		$middleware = new OAuth2Middleware(
			$this->tokenManager,
			$this->refreshProvider,
			$this->config
		);

		// Create HTTP client with middleware if not already created
		if ($this->httpClient === null) {
			$stack = HandlerStack::create();

			// Wrap middleware in a callable for Guzzle
			$stack->push(function (callable $handler) use ($middleware) {
				return function ($request, array $options) use ($handler, $middleware) {
					// Create a sendRequest callable that unwraps Guzzle promises
					$sendRequest = function ($req, $opts) use ($handler) {
						$promise = $handler($req, $opts);
						// Wait for the promise to resolve and return the response
						return $promise->wait();
					};

					// Let middleware handle the request (returns ResponseInterface)
					$response = $middleware->handle($sendRequest, $request, null, $options);

					// Wrap response back in a promise for Guzzle
					return \GuzzleHttp\Promise\Create::promiseFor($response);
				};
			});

			$this->httpClient = new Client(['handler' => $stack]);

			$this->log('info', 'HTTP client created with OAuth2 middleware');
		} else {
			$this->log('warning', 'HTTP client already exists, OAuth2 middleware not added');
		}

		$this->log('info', 'OAuth token refresh enabled', [
			'has_expiry' => $expiresIn !== null,
			'has_callback' => $this->authBuilder !== null && $this->authBuilder->getTokenRefreshCallback() !== null
		]);
	}

	/**
	 * Get the TokenManager instance
	 *
	 * @return TokenManager|null Token manager if OAuth refresh is configured
	 */
	public function getTokenManager(): ?TokenManager {
		return $this->tokenManager;
	}

	/**
	 * Get the RefreshProvider instance
	 *
	 * @return BambooHRTokenRefreshProvider|null Refresh provider if OAuth refresh is configured
	 */
	public function getRefreshProvider(): ?BambooHRTokenRefreshProvider {
		return $this->refreshProvider;
	}

	/**
	 * Internal logging method
	 *
	 * @param string               $level Log level
	 * @param string               $message Log message
	 * @param array<string, mixed> $context Additional context
	 * @return void
	 */
	private function log(string $level, string $message, array $context = []): void {
		$this->logger->log($level, $message, $context);
	}

	/**
	 * Validate that required configuration is set
	 *
	 * @return void
	 * @throws \InvalidArgumentException if configuration is invalid
	 */
	private function validateConfiguration(): void {
		// Check that authentication is configured
		$hasApiKey = !empty($this->config->getUsername());
		$hasOAuth = !empty($this->config->getAccessToken());

		if (!$hasApiKey && !$hasOAuth) {
			throw new \InvalidArgumentException(
				'Authentication is required. Use withApiKey() or withOAuth()'
			);
		}

		// Check that host is configured
		$host = $this->config->getHost();
		if (empty($host) || $host === 'https://companySubDomain.bamboohr.com') {
			throw new \InvalidArgumentException(
				'Company domain is required. Use forCompany() to set your company subdomain'
			);
		}
	}
}
