# BhrSdk\OnboardingApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**cancelNewHirePacket()**](OnboardingApi.md#cancelNewHirePacket) | **POST** /api/v1/new-hire-packets/{id}/cancel | Cancel New Hire Packet |
| [**createEmployeeOnboardingExperience()**](OnboardingApi.md#createEmployeeOnboardingExperience) | **POST** /api/v1/employees/{employeeId}/onboarding-experiences | Create Employee Onboarding Experience |
| [**createNewHirePacket()**](OnboardingApi.md#createNewHirePacket) | **POST** /api/v1/new-hire-packets | Create New Hire Packet |
| [**deleteNewHirePacket()**](OnboardingApi.md#deleteNewHirePacket) | **DELETE** /api/v1/new-hire-packets/{id} | Delete New Hire Packet |
| [**getEmployeeOnboardingExperience()**](OnboardingApi.md#getEmployeeOnboardingExperience) | **GET** /api/v1/employees/{employeeId}/onboarding-experiences/{onboardingExperienceId} | Get Employee Onboarding Experience by Id |
| [**getNewHirePacket()**](OnboardingApi.md#getNewHirePacket) | **GET** /api/v1/new-hire-packets/{id} | Get New Hire Packet by Id |
| [**getWelcomeNewHiresWidget()**](OnboardingApi.md#getWelcomeNewHiresWidget) | **GET** /api/v1/onboarding/new-hire-widget | Get Welcome New Hires Widget |
| [**listEmployeeOnboardingExperiences()**](OnboardingApi.md#listEmployeeOnboardingExperiences) | **GET** /api/v1/employees/{employeeId}/onboarding-experiences | List Employee Onboarding Experiences |
| [**listNewHirePackets()**](OnboardingApi.md#listNewHirePackets) | **GET** /api/v1/new-hire-packets | List New Hire Packets |
| [**sendNewHirePacket()**](OnboardingApi.md#sendNewHirePacket) | **POST** /api/v1/new-hire-packets/{id}/send | Send New Hire Packet |
| [**updateNewHirePacket()**](OnboardingApi.md#updateNewHirePacket) | **PUT** /api/v1/new-hire-packets/{id} | Update New Hire Packet |
| [**updateNewHirePacketGtkyAnswerVisibility()**](OnboardingApi.md#updateNewHirePacketGtkyAnswerVisibility) | **PUT** /api/v1/new-hire-packets/{id}/question-visibility | Update GTKY Answer Visibility for a New Hire Packet |


## `cancelNewHirePacket()`

```php
cancelNewHirePacket($id): \BhrSdk\Model\NewHirePacketPublicApi
```

Cancel New Hire Packet

Cancels the new hire packet. Completed packets cannot be cancelled.  OAuth Scopes: onboarding.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->cancelNewHirePacket($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->cancelNewHirePacket: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\NewHirePacketPublicApi**](../Model/NewHirePacketPublicApi.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createEmployeeOnboardingExperience()`

```php
createEmployeeOnboardingExperience($employee_id, $create_employee_onboarding_experience_request): \BhrSdk\Model\OnboardingExperiencePublicApi
```

Create Employee Onboarding Experience

Creates (starts) an onboarding experience workflow for the employee’s existing new hire packet instance. Requires the onboarding experience phase-1 and workflow framework company toggles. Optional sentDateTime may be supplied for workflow idempotency (ISO 8601 or legacy datetime string accepted when non-empty).  OAuth Scopes: onboarding.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int
$create_employee_onboarding_experience_request = new \BhrSdk\Model\CreateEmployeeOnboardingExperienceRequest(); // \BhrSdk\Model\CreateEmployeeOnboardingExperienceRequest

try {
    $result = $apiInstance->createEmployeeOnboardingExperience($employee_id, $create_employee_onboarding_experience_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->createEmployeeOnboardingExperience: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**|  | |
| **create_employee_onboarding_experience_request** | [**\BhrSdk\Model\CreateEmployeeOnboardingExperienceRequest**](../Model/CreateEmployeeOnboardingExperienceRequest.md)|  | [optional] |

### Return type

[**\BhrSdk\Model\OnboardingExperiencePublicApi**](../Model/OnboardingExperiencePublicApi.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createNewHirePacket()`

```php
createNewHirePacket($create_new_hire_packet_request): \BhrSdk\Model\NewHirePacketPublicApi
```

Create New Hire Packet

Creates a new hire packet instance (draft) for an employee. Company configuration is applied for default inclusion flags.  OAuth Scopes: onboarding.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_new_hire_packet_request = new \BhrSdk\Model\CreateNewHirePacketRequest(); // \BhrSdk\Model\CreateNewHirePacketRequest

try {
    $result = $apiInstance->createNewHirePacket($create_new_hire_packet_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->createNewHirePacket: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_new_hire_packet_request** | [**\BhrSdk\Model\CreateNewHirePacketRequest**](../Model/CreateNewHirePacketRequest.md)|  | |

### Return type

[**\BhrSdk\Model\NewHirePacketPublicApi**](../Model/NewHirePacketPublicApi.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteNewHirePacket()`

```php
deleteNewHirePacket($id)
```

Delete New Hire Packet

Deletes a new hire packet instance by primary key.  OAuth Scopes: onboarding.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $apiInstance->deleteNewHirePacket($id);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->deleteNewHirePacket: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getEmployeeOnboardingExperience()`

```php
getEmployeeOnboardingExperience($employee_id, $onboarding_experience_id): \BhrSdk\Model\OnboardingExperiencePublicApi
```

Get Employee Onboarding Experience by Id

Returns a single onboarding experience when the onboarding experience phase-1 and workflow framework company toggles are enabled, the employee has at least one running OnboardingExperienceWorkflow (execution status RUNNING), the path id matches their current new hire packet instance id, and the row belongs to the employee. NHP fields are referenced by id only.  OAuth Scopes: onboarding

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int
$onboarding_experience_id = 56; // int

try {
    $result = $apiInstance->getEmployeeOnboardingExperience($employee_id, $onboarding_experience_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->getEmployeeOnboardingExperience: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**|  | |
| **onboarding_experience_id** | **int**|  | |

### Return type

[**\BhrSdk\Model\OnboardingExperiencePublicApi**](../Model/OnboardingExperiencePublicApi.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getNewHirePacket()`

```php
getNewHirePacket($id): \BhrSdk\Model\NewHirePacketPublicApi
```

Get New Hire Packet by Id

Returns a single new hire packet instance with a derived status. Sub-resources (sections, tasks, questions, GTKY) are not included.  OAuth Scopes: onboarding

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->getNewHirePacket($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->getNewHirePacket: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\NewHirePacketPublicApi**](../Model/NewHirePacketPublicApi.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWelcomeNewHiresWidget()`

```php
getWelcomeNewHiresWidget(): \BhrSdk\Model\NewHireWidgetResponse
```

Get Welcome New Hires Widget

Returns the upcoming-new-hires data that powers the BambooHR home \"Welcome New Hires\" widget. Items are ordered by most recent hire date first. The list reflects the authenticated user's new-hire-packet and company-directory access — when either is missing the response is an empty list (not 403). Sensitive contact fields (work email, home email) are never returned.  OAuth Scopes: onboarding

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getWelcomeNewHiresWidget();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->getWelcomeNewHiresWidget: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\NewHireWidgetResponse**](../Model/NewHireWidgetResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEmployeeOnboardingExperiences()`

```php
listEmployeeOnboardingExperiences($employee_id): \BhrSdk\Model\OnboardingExperiencesListResponse
```

List Employee Onboarding Experiences

Returns onboarding experiences for the employee when the onboarding experience phase-1 and workflow framework company toggles are enabled, and at least one OnboardingExperienceWorkflow execution is running for them. Each item is projected from the employee’s new hire packet instance row for the same public id contract (no embedded NHP payload).  OAuth Scopes: onboarding

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int

try {
    $result = $apiInstance->listEmployeeOnboardingExperiences($employee_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->listEmployeeOnboardingExperiences: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**|  | |

### Return type

[**\BhrSdk\Model\OnboardingExperiencesListResponse**](../Model/OnboardingExperiencesListResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listNewHirePackets()`

```php
listNewHirePackets($page, $page_size): \BhrSdk\Model\NewHirePacketsListResponse
```

List New Hire Packets

Returns a paginated list of new hire packet instances for the company. Each item is a flat summary (no sections, tasks, questions, or GTKY recipients).  OAuth Scopes: onboarding

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page = 56; // int
$page_size = 56; // int

try {
    $result = $apiInstance->listNewHirePackets($page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->listNewHirePackets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page** | **int**|  | [optional] |
| **page_size** | **int**|  | [optional] |

### Return type

[**\BhrSdk\Model\NewHirePacketsListResponse**](../Model/NewHirePacketsListResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendNewHirePacket()`

```php
sendNewHirePacket($id): \BhrSdk\Model\NewHirePacketPublicApi
```

Send New Hire Packet

Sends the new hire packet for that packet's employee (email or onboarding experience workflow, depending on company configuration). The packet must be in draft state.  OAuth Scopes: onboarding.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->sendNewHirePacket($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->sendNewHirePacket: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\NewHirePacketPublicApi**](../Model/NewHirePacketPublicApi.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateNewHirePacket()`

```php
updateNewHirePacket($id, $new_hire_packet_public_api_writable_body): \BhrSdk\Model\NewHirePacketPublicApi
```

Update New Hire Packet

Updates an existing new hire packet instance. Sent, viewed, and completed timestamps are not changed through this endpoint.  OAuth Scopes: onboarding.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$new_hire_packet_public_api_writable_body = new \BhrSdk\Model\NewHirePacketPublicApiWritableBody(); // \BhrSdk\Model\NewHirePacketPublicApiWritableBody

try {
    $result = $apiInstance->updateNewHirePacket($id, $new_hire_packet_public_api_writable_body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->updateNewHirePacket: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **new_hire_packet_public_api_writable_body** | [**\BhrSdk\Model\NewHirePacketPublicApiWritableBody**](../Model/NewHirePacketPublicApiWritableBody.md)|  | |

### Return type

[**\BhrSdk\Model\NewHirePacketPublicApi**](../Model/NewHirePacketPublicApi.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateNewHirePacketGtkyAnswerVisibility()`

```php
updateNewHirePacketGtkyAnswerVisibility($id, $new_hire_packet_gtky_answer_visibility_request): \BhrSdk\Model\NewHirePacketGtkyAnswerVisibilityResponse
```

Update GTKY Answer Visibility for a New Hire Packet

Shows or hides get-to-know-you (GTKY) question answers for the packet. Omit questionIds to toggle all answers (same as the legacy BFF POST /onboarding/questions/visibility/{newHirePacketId} with a visible query flag). Send questionIds to toggle only specific personal questions linked to this new hire packet. Requires the same edit access as other NHP writes. When the employee has a hire date set, updates are rejected once the company-local calendar date is on or after that date (same rule as GET /onboarding/questions/{newHirePacketId}, which redirects to expired in that case). Draft employees without a hire date are not blocked.  OAuth Scopes: onboarding.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\OnboardingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$new_hire_packet_gtky_answer_visibility_request = new \BhrSdk\Model\NewHirePacketGtkyAnswerVisibilityRequest(); // \BhrSdk\Model\NewHirePacketGtkyAnswerVisibilityRequest

try {
    $result = $apiInstance->updateNewHirePacketGtkyAnswerVisibility($id, $new_hire_packet_gtky_answer_visibility_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OnboardingApi->updateNewHirePacketGtkyAnswerVisibility: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **new_hire_packet_gtky_answer_visibility_request** | [**\BhrSdk\Model\NewHirePacketGtkyAnswerVisibilityRequest**](../Model/NewHirePacketGtkyAnswerVisibilityRequest.md)|  | |

### Return type

[**\BhrSdk\Model\NewHirePacketGtkyAnswerVisibilityResponse**](../Model/NewHirePacketGtkyAnswerVisibilityResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
