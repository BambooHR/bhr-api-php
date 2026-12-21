# BhrSdk\AccountInformationApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getAllCurrencyTypes()**](AccountInformationApi.md#getAllCurrencyTypes) | **GET** /api/v1/meta/currency/types | Get All Currency Types |
| [**getAllProvinces()**](AccountInformationApi.md#getAllProvinces) | **GET** /api/v1/meta/provinces | Get All Provinces |
| [**getCountriesOptions()**](AccountInformationApi.md#getCountriesOptions) | **GET** /api/v1/meta/countries/options | Get Countries |
| [**getCountryById()**](AccountInformationApi.md#getCountryById) | **GET** /api/v1/meta/countries/{id} | Get Country by ID |
| [**getCurrencyConversions()**](AccountInformationApi.md#getCurrencyConversions) | **GET** /api/v1/meta/currency-conversions | Get Currency Conversion Rates |
| [**getMetaCompany()**](AccountInformationApi.md#getMetaCompany) | **GET** /api/v1/meta/company | Get Company Properties |
| [**getStatesByCountryId()**](AccountInformationApi.md#getStatesByCountryId) | **GET** /api/v1/meta/provinces/{countryId} | List States and Provinces for a Country by Country ID |
| [**getTimezoneById()**](AccountInformationApi.md#getTimezoneById) | **GET** /api/v1/meta/timezones/{id} | Get Timezone by ID |
| [**getTimezoneByZip()**](AccountInformationApi.md#getTimezoneByZip) | **GET** /api/v1/meta/timezones/by-zip/{zip} | Get Timezone by ZIP Code |
| [**listBankHolidays()**](AccountInformationApi.md#listBankHolidays) | **GET** /api/v1/meta/bank-holidays | List Bank Holidays |
| [**listIndustries()**](AccountInformationApi.md#listIndustries) | **GET** /api/v1/meta/industries | List Industries |
| [**listTimezones()**](AccountInformationApi.md#listTimezones) | **GET** /api/v1/meta/timezones | List Timezones |
| [**listUsers()**](AccountInformationApi.md#listUsers) | **GET** /api/v1/meta/users | List Users |


## `getAllCurrencyTypes()`

```php
getAllCurrencyTypes(): \BhrSdk\Model\MetaCurrencyTypeItem[]
```

Get All Currency Types

Returns a JSON array of supported currency catalog entries. Each object includes `id`, `code`, `name`, `symbol` (display symbol), and `symbolPosition`—an integer discriminator: `0` = symbol before the amount (prefix) and `1` = after the amount (postfix), matching the values returned in the JSON body.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getAllCurrencyTypes();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getAllCurrencyTypes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\MetaCurrencyTypeItem[]**](../Model/MetaCurrencyTypeItem.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAllProvinces()`

```php
getAllProvinces(): \BhrSdk\Model\ProvinceItem[]
```

Get All Provinces

Returns a flat list of all states and provinces across every country. Each entry includes a numeric ID, the countryId it belongs to, an abbreviation label (e.g. \"UT\"), an ISO 3166-2 code (e.g. \"US-UT\"), and a full name. Use the countryId field to filter client-side.  OAuth Scopes: meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getAllProvinces();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getAllProvinces: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\ProvinceItem[]**](../Model/ProvinceItem.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCountriesOptions()`

```php
getCountriesOptions($iso_code): \BhrSdk\Model\CountriesOptionsResponse
```

Get Countries

Returns a JSON array of every country in the catalog, or a single country object when `isoCode` is supplied. Each element has `id` (Country ID), `name` (Country Name), and `isoCode` (ISO 3166-1 alpha-2 code or null when unset).  OAuth Scopes: field, meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$iso_code = 'iso_code_example'; // string | ISO 3166-1 alpha-2 country code (exactly two letters). When present, returns the matching country as a single object instead of the full array.

try {
    $result = $apiInstance->getCountriesOptions($iso_code);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getCountriesOptions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **iso_code** | **string**| ISO 3166-1 alpha-2 country code (exactly two letters). When present, returns the matching country as a single object instead of the full array. | [optional] |

### Return type

[**\BhrSdk\Model\CountriesOptionsResponse**](../Model/CountriesOptionsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCountryById()`

```php
getCountryById($id): \BhrSdk\Model\CountrySchema
```

Get Country by ID

Returns a single country from the catalog as a JSON object, identified by its numeric id. Each field matches the corresponding element returned by Get Countries (`get-countries-options`). Use this for a single country lookup by id. For ISO 3166-1 code lookup or the full country list, use Get Countries (`get-countries-options`) instead.  OAuth Scopes: meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Country id, as a numeric string. Obtain valid ids from the `id` field of Get Countries (`get-countries-options`).

try {
    $result = $apiInstance->getCountryById($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getCountryById: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Country id, as a numeric string. Obtain valid ids from the &#x60;id&#x60; field of Get Countries (&#x60;get-countries-options&#x60;). | |

### Return type

[**\BhrSdk\Model\CountrySchema**](../Model/CountrySchema.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCurrencyConversions()`

```php
getCurrencyConversions($base_currency): \BhrSdk\Model\CurrencyConversionsResponse
```

Get Currency Conversion Rates

Returns the latest currency conversion rate snapshot for a single base currency. The response is a single JSON object whose `rates` field is a map of ISO 4217 currency codes to conversion rates relative to the base currency; the base currency itself maps to `1`. The rate-map keys match the `code` values from **Get All Currency Types** (`get-all-currency-types`). A well-formed base currency code that has no stored snapshot returns 404 rather than an empty object.  OAuth Scopes: meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$base_currency = 'USD'; // string | ISO 4217 alphabetic base currency code (for example USD or EUR). Case-insensitive; values are normalized to uppercase. Defaults to USD when omitted. A well-formed code with no stored rate snapshot returns 404.

try {
    $result = $apiInstance->getCurrencyConversions($base_currency);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getCurrencyConversions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **base_currency** | **string**| ISO 4217 alphabetic base currency code (for example USD or EUR). Case-insensitive; values are normalized to uppercase. Defaults to USD when omitted. A well-formed code with no stored rate snapshot returns 404. | [optional] [default to &#39;USD&#39;] |

### Return type

[**\BhrSdk\Model\CurrencyConversionsResponse**](../Model/CurrencyConversionsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMetaCompany()`

```php
getMetaCompany(): \BhrSdk\Model\MetaCompanyPropertiesResponse
```

Get Company Properties

Get company properties including ID, name, domain, and base API URL. Provides essential company metadata for API access.  OAuth Scopes: company:info

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getMetaCompany();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getMetaCompany: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\MetaCompanyPropertiesResponse**](../Model/MetaCompanyPropertiesResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getStatesByCountryId()`

```php
getStatesByCountryId($country_id): \BhrSdk\Model\StateProvinceResponseSchema
```

List States and Provinces for a Country by Country ID

Returns the list of states or provinces for the specified country, sorted alphabetically by abbreviation (`options[].label`). Each item follows StateProvinceSchema: `label` is the subdivision abbreviation (e.g. \"UT\"), not the full name; `name` is the full subdivision name; `iso` is the ISO 3166-2 code (e.g. \"US-UT\"). Use a `countryId` from `GET /api/v1/meta/countries/options` (the `id` field on the row for the country) so it matches the countries list.  OAuth Scopes: field

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$country_id = 56; // int | Numeric id of the country, taken from the countries options list. Use the `id` of the target country from `GET /api/v1/meta/countries/options`.

try {
    $result = $apiInstance->getStatesByCountryId($country_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getStatesByCountryId: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **country_id** | **int**| Numeric id of the country, taken from the countries options list. Use the &#x60;id&#x60; of the target country from &#x60;GET /api/v1/meta/countries/options&#x60;. | |

### Return type

[**\BhrSdk\Model\StateProvinceResponseSchema**](../Model/StateProvinceResponseSchema.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTimezoneById()`

```php
getTimezoneById($id): \BhrSdk\Model\TimezoneResource
```

Get Timezone by ID

Retrieves a single timezone by its numeric ID. Returns the same timezone resource shape used by the list endpoint.  OAuth Scopes: meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The numeric ID of the timezone to retrieve.

try {
    $result = $apiInstance->getTimezoneById($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getTimezoneById: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The numeric ID of the timezone to retrieve. | |

### Return type

[**\BhrSdk\Model\TimezoneResource**](../Model/TimezoneResource.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTimezoneByZip()`

```php
getTimezoneByZip($zip): \BhrSdk\Model\TimezoneResource
```

Get Timezone by ZIP Code

Retrieves the timezone for a US ZIP code. Returns the same timezone resource shape used by the list endpoint. Only US ZIP codes are supported; valid 5-digit ZIPs that are not present in our reference data return a 404.  OAuth Scopes: meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$zip = 84604; // string | A 5-digit US ZIP code.

try {
    $result = $apiInstance->getTimezoneByZip($zip);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->getTimezoneByZip: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **zip** | **string**| A 5-digit US ZIP code. | |

### Return type

[**\BhrSdk\Model\TimezoneResource**](../Model/TimezoneResource.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listBankHolidays()`

```php
listBankHolidays($year): \BhrSdk\Model\BankHoliday[]
```

List Bank Holidays

Returns global bank holiday reference dates (US federal and related bank holidays maintained by BambooHR), not company-configured holidays. The response is a JSON array of holiday objects sorted by date in ascending order. Provide `year` to return only holidays whose dates fall within that calendar year; omit it to return the full multi-year reference set.  OAuth Scopes: meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$year = 56; // int | When set, only holidays whose dates fall in this calendar year are returned. When omitted, all bank holidays are returned. Values outside 1-9999 return 422.

try {
    $result = $apiInstance->listBankHolidays($year);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->listBankHolidays: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **year** | **int**| When set, only holidays whose dates fall in this calendar year are returned. When omitted, all bank holidays are returned. Values outside 1-9999 return 422. | [optional] |

### Return type

[**\BhrSdk\Model\BankHoliday[]**](../Model/BankHoliday.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listIndustries()`

```php
listIndustries(): \BhrSdk\Model\Industry[]
```

List Industries

Returns every industry in BambooHR's reference data as a JSON array. To set a company's industry, pass a returned entry's `id` to Update Company Industry Codes (`put-company-industry-codes`).  OAuth Scopes: meta

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listIndustries();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->listIndustries: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\Industry[]**](../Model/Industry.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimezones()`

```php
listTimezones($page_size, $page, $sort, $select, $filter): \BhrSdk\Model\TimezoneListResponse
```

List Timezones

Retrieves a paginated list of timezones. Supports pagination, filtering, sorting, and field projection via OData query parameters.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$page_size = 500; // int | The number of items to return per page.
$page = 1; // int | The page number to retrieve.
$sort = ''; // string | Ordering by OData (Open Data Protocol) v4 specification
$select = ''; // string | Projection (field selection) by OData specification
$filter = ''; // string | Filter by an OData (Open Data Protocol) v4 specification

try {
    $result = $apiInstance->listTimezones($page_size, $page, $sort, $select, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->listTimezones: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page_size** | **int**| The number of items to return per page. | [optional] [default to 500] |
| **page** | **int**| The page number to retrieve. | [optional] [default to 1] |
| **sort** | **string**| Ordering by OData (Open Data Protocol) v4 specification | [optional] [default to &#39;&#39;] |
| **select** | **string**| Projection (field selection) by OData specification | [optional] [default to &#39;&#39;] |
| **filter** | **string**| Filter by an OData (Open Data Protocol) v4 specification | [optional] [default to &#39;&#39;] |

### Return type

[**\BhrSdk\Model\TimezoneListResponse**](../Model/TimezoneListResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listUsers()`

```php
listUsers($accept_header_parameter, $status): array<string,\BhrSdk\Model\ListUsersResponseValue>
```

List Users

Returns all users for the company, optionally filtered by status. Each user entry includes a user ID, associated employee ID, name, email address (resolved in priority order: work, home, account), account status, and last login time when available.  Pass a comma-separated list of status values via the `status` query parameter to filter results. Valid values are `enabled` and `disabled`. If the parameter is omitted or contains only unrecognized values, users of all statuses are returned. Support admin accounts are always excluded from the response.  The response format is determined by the `Accept` request header. Send `Accept: application/json` to receive JSON; omit the header or send any other value to receive XML.  OAuth Scopes: user, user:management

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\AccountInformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$accept_header_parameter = 'accept_header_parameter_example'; // string | This endpoint can produce either JSON or XML.
$status = enabled; // string | Comma-separated list of statuses to filter by. Valid values: `enabled`, `disabled`. Defaults to returning users of all statuses when omitted or when no recognized value is provided.

try {
    $result = $apiInstance->listUsers($accept_header_parameter, $status);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountInformationApi->listUsers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **accept_header_parameter** | **string**| This endpoint can produce either JSON or XML. | [optional] |
| **status** | **string**| Comma-separated list of statuses to filter by. Valid values: &#x60;enabled&#x60;, &#x60;disabled&#x60;. Defaults to returning users of all statuses when omitted or when no recognized value is provided. | [optional] |

### Return type

[**array<string,\BhrSdk\Model\ListUsersResponseValue>**](../Model/ListUsersResponseValue.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/xml`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
