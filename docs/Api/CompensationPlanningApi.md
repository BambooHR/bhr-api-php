# BhrSdk\CompensationPlanningApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**assignCompensationPlanningCycleAdmins()**](CompensationPlanningApi.md#assignCompensationPlanningCycleAdmins) | **POST** /api/v1/compensation/planning_cycles/{id}/admins | Assign Cycle Admins |
| [**assignCompensationPlanningCycleEmployees()**](CompensationPlanningApi.md#assignCompensationPlanningCycleEmployees) | **POST** /api/v1/compensation/planning_cycles/{id}/employees | Assign Employees to Cycle |
| [**completeCompensationPlanningCycle()**](CompensationPlanningApi.md#completeCompensationPlanningCycle) | **PUT** /api/v1/compensation/planning_cycles/{id}/complete | Complete Compensation Planning Cycle |
| [**createCompensationPlanningCycle()**](CompensationPlanningApi.md#createCompensationPlanningCycle) | **POST** /api/v1/compensation/planning_cycles | Create Compensation Planning Cycle |
| [**deleteCompensationPlanningCycle()**](CompensationPlanningApi.md#deleteCompensationPlanningCycle) | **DELETE** /api/v1/compensation/planning_cycles/{id} | Delete Compensation Planning Cycle |
| [**exportCompensationPlanningCycleWorksheet()**](CompensationPlanningApi.md#exportCompensationPlanningCycleWorksheet) | **GET** /api/v1/compensation/planning_cycles/{id}/worksheet/export | Export Compensation Planning Cycle Worksheet to CSV |
| [**getCompensationPlanningCycle()**](CompensationPlanningApi.md#getCompensationPlanningCycle) | **GET** /api/v1/compensation/planning_cycles/{id} | Get Compensation Planning Cycle Details |
| [**getCompensationPlanningCycleApprovals()**](CompensationPlanningApi.md#getCompensationPlanningCycleApprovals) | **GET** /api/v1/compensation/planning_cycles/{id}/approvals | Get Compensation Planning Approval Flows |
| [**getCompensationPlanningCycleBudgets()**](CompensationPlanningApi.md#getCompensationPlanningCycleBudgets) | **GET** /api/v1/compensation/planning_cycles/{id}/budgets | Get Compensation Planning Cycle Budgets |
| [**getCompensationPlanningCycleChangeComm()**](CompensationPlanningApi.md#getCompensationPlanningCycleChangeComm) | **GET** /api/v1/compensation/planning_cycles/{id}/change_comm | Get Change Communication Letter Details |
| [**getCompensationPlanningCycleSummary()**](CompensationPlanningApi.md#getCompensationPlanningCycleSummary) | **GET** /api/v1/compensation/planning_cycles/{id}/summary | Get Compensation Planning Cycle Summary |
| [**getCompensationPlanningCycleWorksheet()**](CompensationPlanningApi.md#getCompensationPlanningCycleWorksheet) | **GET** /api/v1/compensation/planning_cycles/{id}/worksheet | Get Compensation Planning Cycle Worksheet |
| [**importCompensationPlanningCycleBudgetBreakdown()**](CompensationPlanningApi.md#importCompensationPlanningCycleBudgetBreakdown) | **POST** /api/v1/compensation/planning_cycles/{id}/budgets/import | Import Budget Breakdown |
| [**launchCompensationPlanningCycle()**](CompensationPlanningApi.md#launchCompensationPlanningCycle) | **PUT** /api/v1/compensation/planning_cycles/{id}/launch | Launch Compensation Planning Cycle |
| [**listCompensationPlanningCycleAdmins()**](CompensationPlanningApi.md#listCompensationPlanningCycleAdmins) | **GET** /api/v1/compensation/planning_cycles/{id}/admins | List Compensation Planning Cycle Admins |
| [**listCompensationPlanningCycleEmployees()**](CompensationPlanningApi.md#listCompensationPlanningCycleEmployees) | **GET** /api/v1/compensation/planning_cycles/{id}/employees | List Employees in Compensation Planning Cycle |
| [**listCompensationPlanningCycles()**](CompensationPlanningApi.md#listCompensationPlanningCycles) | **GET** /api/v1/compensation/planning_cycles | List Compensation Planning Cycles |
| [**sendCompensationPlanningCycleRecommendations()**](CompensationPlanningApi.md#sendCompensationPlanningCycleRecommendations) | **POST** /api/v1/compensation/planning_cycles/{id}/recommendations/send | Send Recommendations to Next Stage |
| [**unassignCompensationPlanningCycleAdmin()**](CompensationPlanningApi.md#unassignCompensationPlanningCycleAdmin) | **DELETE** /api/v1/compensation/planning_cycles/{id}/admins/{employeeId} | Unassign Cycle Admin |
| [**unassignCompensationPlanningCycleApprovalEmployee()**](CompensationPlanningApi.md#unassignCompensationPlanningCycleApprovalEmployee) | **DELETE** /api/v1/compensation/planning_cycles/{id}/approvals/employee/{employeeId} | Unassign from Approval Flow |
| [**unassignCompensationPlanningCycleEmployees()**](CompensationPlanningApi.md#unassignCompensationPlanningCycleEmployees) | **DELETE** /api/v1/compensation/planning_cycles/{id}/employees | Unassign Employees from Cycle |
| [**updateCompensationPlanningCycle()**](CompensationPlanningApi.md#updateCompensationPlanningCycle) | **PUT** /api/v1/compensation/planning_cycles/{id} | Update Compensation Planning Cycle |
| [**updateCompensationPlanningCycleApprovalFlow()**](CompensationPlanningApi.md#updateCompensationPlanningCycleApprovalFlow) | **PUT** /api/v1/compensation/planning_cycles/{id}/approvals/{templateId} | Update Approval Flow |
| [**updateCompensationPlanningCycleBudgetBreakdown()**](CompensationPlanningApi.md#updateCompensationPlanningCycleBudgetBreakdown) | **PUT** /api/v1/compensation/planning_cycles/{id}/budgets/breakdown | Update Budget Breakdown |
| [**updateCompensationPlanningCycleBudgetGuidelines()**](CompensationPlanningApi.md#updateCompensationPlanningCycleBudgetGuidelines) | **PUT** /api/v1/compensation/planning_cycles/{id}/budgets/guidelines | Update Budget Guidelines |
| [**updateCompensationPlanningCycleChangeCommTemplate()**](CompensationPlanningApi.md#updateCompensationPlanningCycleChangeCommTemplate) | **PUT** /api/v1/compensation/planning_cycles/{id}/change_comm/template | Update Change Comm Template |
| [**updateCompensationPlanningCycleFinalApprover()**](CompensationPlanningApi.md#updateCompensationPlanningCycleFinalApprover) | **POST** /api/v1/compensation/planning_cycles/{id}/approvals/final_approver/{employeeId} | Update Final Approver |
| [**updateCompensationPlanningCycleRecommendations()**](CompensationPlanningApi.md#updateCompensationPlanningCycleRecommendations) | **POST** /api/v1/compensation/planning_cycles/{id}/recommendations | Update Recommendations |


## `assignCompensationPlanningCycleAdmins()`

```php
assignCompensationPlanningCycleAdmins($id, $assign_compensation_planning_cycle_admins_request): \BhrSdk\Model\AddCycleAdminsResponse
```

Assign Cycle Admins

Add one or more cycle admins by internal employee IDs.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$assign_compensation_planning_cycle_admins_request = new \BhrSdk\Model\AssignCompensationPlanningCycleAdminsRequest(); // \BhrSdk\Model\AssignCompensationPlanningCycleAdminsRequest

try {
    $result = $apiInstance->assignCompensationPlanningCycleAdmins($id, $assign_compensation_planning_cycle_admins_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->assignCompensationPlanningCycleAdmins: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **assign_compensation_planning_cycle_admins_request** | [**\BhrSdk\Model\AssignCompensationPlanningCycleAdminsRequest**](../Model/AssignCompensationPlanningCycleAdminsRequest.md)|  | |

### Return type

[**\BhrSdk\Model\AddCycleAdminsResponse**](../Model/AddCycleAdminsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `assignCompensationPlanningCycleEmployees()`

```php
assignCompensationPlanningCycleEmployees($id, $assign_compensation_planning_cycle_employees_request)
```

Assign Employees to Cycle

Add employees to a compensation planning cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$assign_compensation_planning_cycle_employees_request = new \BhrSdk\Model\AssignCompensationPlanningCycleEmployeesRequest(); // \BhrSdk\Model\AssignCompensationPlanningCycleEmployeesRequest | Internal employee IDs to add

try {
    $apiInstance->assignCompensationPlanningCycleEmployees($id, $assign_compensation_planning_cycle_employees_request);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->assignCompensationPlanningCycleEmployees: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **assign_compensation_planning_cycle_employees_request** | [**\BhrSdk\Model\AssignCompensationPlanningCycleEmployeesRequest**](../Model/AssignCompensationPlanningCycleEmployeesRequest.md)| Internal employee IDs to add | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `completeCompensationPlanningCycle()`

```php
completeCompensationPlanningCycle($id): \BhrSdk\Model\CompensationPlanningCycleCompleteResponse
```

Complete Compensation Planning Cycle

Complete a compensation planning cycle and finalize employee compensation records.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->completeCompensationPlanningCycle($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->completeCompensationPlanningCycle: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\CompensationPlanningCycleCompleteResponse**](../Model/CompensationPlanningCycleCompleteResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createCompensationPlanningCycle()`

```php
createCompensationPlanningCycle(): \BhrSdk\Model\CompensationPlanningCycleCreateResponse
```

Create Compensation Planning Cycle

Create a new compensation planning cycle with default settings.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->createCompensationPlanningCycle();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->createCompensationPlanningCycle: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\CompensationPlanningCycleCreateResponse**](../Model/CompensationPlanningCycleCreateResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteCompensationPlanningCycle()`

```php
deleteCompensationPlanningCycle($id)
```

Delete Compensation Planning Cycle

Delete a compensation planning cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $apiInstance->deleteCompensationPlanningCycle($id);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->deleteCompensationPlanningCycle: ', $e->getMessage(), PHP_EOL;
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
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `exportCompensationPlanningCycleWorksheet()`

```php
exportCompensationPlanningCycleWorksheet($id, $type): \SplFileObject
```

Export Compensation Planning Cycle Worksheet to CSV

Download compensation planning worksheet data as a UTF-8 CSV (Excel-friendly BOM). Same row scope as GET worksheet; omit `type` for the default view. Columns stay the fixed legacy set, with Employee ID first, including when compensation planning v2 is on.  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$type = 'type_example'; // string | Worksheet context: recommendations, approvals, or overview (overview requires cycle admin).

try {
    $result = $apiInstance->exportCompensationPlanningCycleWorksheet($id, $type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->exportCompensationPlanningCycleWorksheet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **type** | **string**| Worksheet context: recommendations, approvals, or overview (overview requires cycle admin). | [optional] |

### Return type

**\SplFileObject**

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `text/csv`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCompensationPlanningCycle()`

```php
getCompensationPlanningCycle($id): \BhrSdk\Model\DetailsAndCurrencyResponseDataObject
```

Get Compensation Planning Cycle Details

Get compensation planning cycle details and currency settings for a cycle.  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->getCompensationPlanningCycle($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->getCompensationPlanningCycle: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\DetailsAndCurrencyResponseDataObject**](../Model/DetailsAndCurrencyResponseDataObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCompensationPlanningCycleApprovals()`

```php
getCompensationPlanningCycleApprovals($id, $group_by): \BhrSdk\Model\GroupedApprovalFlowsViewObject
```

Get Compensation Planning Approval Flows

Get approval flows for the compensation planning cycle (grouped by department by default).  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$group_by = 'group_by_example'; // string | Optional grouping for flows (e.g. department)

try {
    $result = $apiInstance->getCompensationPlanningCycleApprovals($id, $group_by);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->getCompensationPlanningCycleApprovals: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **group_by** | **string**| Optional grouping for flows (e.g. department) | [optional] |

### Return type

[**\BhrSdk\Model\GroupedApprovalFlowsViewObject**](../Model/GroupedApprovalFlowsViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCompensationPlanningCycleBudgets()`

```php
getCompensationPlanningCycleBudgets($id): \BhrSdk\Model\CompensationPlanningBudgetsView
```

Get Compensation Planning Cycle Budgets

Get budget guidelines and breakdown for the compensation planning cycle.  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->getCompensationPlanningCycleBudgets($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->getCompensationPlanningCycleBudgets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\CompensationPlanningBudgetsView**](../Model/CompensationPlanningBudgetsView.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCompensationPlanningCycleChangeComm()`

```php
getCompensationPlanningCycleChangeComm($id): \BhrSdk\Model\CompensationPlanningCycleChangeCommResponse
```

Get Change Communication Letter Details

Get change communication letter details for the compensation planning cycle.  A cycle's letter is either a single message or assembled from ordered sections, and `hasSections` says which. When `hasSections` is false, `changeCommunicationMessageText` is the stored single message. When it is true, that field is the assembled letter instead: the bodies of the sections this cycle can use, joined in stored order. Sections describing a compensation type the cycle does not run are left out, as are sections with no visible content. It is neither everything stored nor any one employee's letter. A section for a compensation type this cycle does not run reaches nobody, so it is excluded; but a recipient also reads only the sections their own award qualifies them for, so a cycle running more than one compensation type assembles more than any single employee is sent. `sections` reports every stored section regardless, with `isActive` marking the ones that reach anyone, and is the precise read. `sections` is read-only; the PUT to `change_comm/template` cannot write it and returns 409 on a cycle that has sections.  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->getCompensationPlanningCycleChangeComm($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->getCompensationPlanningCycleChangeComm: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\CompensationPlanningCycleChangeCommResponse**](../Model/CompensationPlanningCycleChangeCommResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCompensationPlanningCycleSummary()`

```php
getCompensationPlanningCycleSummary($id): \BhrSdk\Model\CompensationPlanningSummaryResponseDataObject
```

Get Compensation Planning Cycle Summary

Get compensation planning cycle summary (progress, stats).  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->getCompensationPlanningCycleSummary($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->getCompensationPlanningCycleSummary: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\CompensationPlanningSummaryResponseDataObject**](../Model/CompensationPlanningSummaryResponseDataObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCompensationPlanningCycleWorksheet()`

```php
getCompensationPlanningCycleWorksheet($id, $type): \BhrSdk\Model\WorksheetDetailsDataObject
```

Get Compensation Planning Cycle Worksheet

Get compensation planning worksheet details for the cycle (recommendations, approvals, or overview context). Omit `type` to use the default view for the current user.  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$type = 'type_example'; // string | Worksheet context: recommendations, approvals, or overview (overview requires cycle admin).

try {
    $result = $apiInstance->getCompensationPlanningCycleWorksheet($id, $type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->getCompensationPlanningCycleWorksheet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **type** | **string**| Worksheet context: recommendations, approvals, or overview (overview requires cycle admin). | [optional] |

### Return type

[**\BhrSdk\Model\WorksheetDetailsDataObject**](../Model/WorksheetDetailsDataObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `importCompensationPlanningCycleBudgetBreakdown()`

```php
importCompensationPlanningCycleBudgetBreakdown($id, $import_compensation_planning_cycle_budget_breakdown_request): \BhrSdk\Model\BudgetBreakdownImportResponse
```

Import Budget Breakdown

Import budget breakdown from structured data and apply to allocations.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$import_compensation_planning_cycle_budget_breakdown_request = new \BhrSdk\Model\ImportCompensationPlanningCycleBudgetBreakdownRequest(); // \BhrSdk\Model\ImportCompensationPlanningCycleBudgetBreakdownRequest | Budget breakdown import data

try {
    $result = $apiInstance->importCompensationPlanningCycleBudgetBreakdown($id, $import_compensation_planning_cycle_budget_breakdown_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->importCompensationPlanningCycleBudgetBreakdown: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **import_compensation_planning_cycle_budget_breakdown_request** | [**\BhrSdk\Model\ImportCompensationPlanningCycleBudgetBreakdownRequest**](../Model/ImportCompensationPlanningCycleBudgetBreakdownRequest.md)| Budget breakdown import data | |

### Return type

[**\BhrSdk\Model\BudgetBreakdownImportResponse**](../Model/BudgetBreakdownImportResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `launchCompensationPlanningCycle()`

```php
launchCompensationPlanningCycle($id)
```

Launch Compensation Planning Cycle

Launch a compensation planning cycle. Validates all cycle data and sets status to Live.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $apiInstance->launchCompensationPlanningCycle($id);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->launchCompensationPlanningCycle: ', $e->getMessage(), PHP_EOL;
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
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCompensationPlanningCycleAdmins()`

```php
listCompensationPlanningCycleAdmins($id): \BhrSdk\Model\CompensationPlanningCycleAdminsResponse
```

List Compensation Planning Cycle Admins

List compensation planning cycle admins.  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->listCompensationPlanningCycleAdmins($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->listCompensationPlanningCycleAdmins: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\CompensationPlanningCycleAdminsResponse**](../Model/CompensationPlanningCycleAdminsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCompensationPlanningCycleEmployees()`

```php
listCompensationPlanningCycleEmployees($id): \BhrSdk\Model\EmployeePickerResponseDataObject
```

List Employees in Compensation Planning Cycle

List employees in the compensation planning cycle (picker data: company roster and membership).  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int

try {
    $result = $apiInstance->listCompensationPlanningCycleEmployees($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->listCompensationPlanningCycleEmployees: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |

### Return type

[**\BhrSdk\Model\EmployeePickerResponseDataObject**](../Model/EmployeePickerResponseDataObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCompensationPlanningCycles()`

```php
listCompensationPlanningCycles(): \BhrSdk\Model\CompensationPlanningCyclesListResponse
```

List Compensation Planning Cycles

List all compensation planning cycles for the company, including status and employee counts.  OAuth Scopes: planning_cycles

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listCompensationPlanningCycles();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->listCompensationPlanningCycles: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\BhrSdk\Model\CompensationPlanningCyclesListResponse**](../Model/CompensationPlanningCyclesListResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendCompensationPlanningCycleRecommendations()`

```php
sendCompensationPlanningCycleRecommendations($id, $send_compensation_planning_cycle_recommendations_request): \BhrSdk\Model\SendRecommendationsResponse
```

Send Recommendations to Next Stage

Send recommendations to the next approval stage for a specific approval flow template.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$send_compensation_planning_cycle_recommendations_request = new \BhrSdk\Model\SendCompensationPlanningCycleRecommendationsRequest(); // \BhrSdk\Model\SendCompensationPlanningCycleRecommendationsRequest

try {
    $result = $apiInstance->sendCompensationPlanningCycleRecommendations($id, $send_compensation_planning_cycle_recommendations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->sendCompensationPlanningCycleRecommendations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **send_compensation_planning_cycle_recommendations_request** | [**\BhrSdk\Model\SendCompensationPlanningCycleRecommendationsRequest**](../Model/SendCompensationPlanningCycleRecommendationsRequest.md)|  | |

### Return type

[**\BhrSdk\Model\SendRecommendationsResponse**](../Model/SendRecommendationsResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unassignCompensationPlanningCycleAdmin()`

```php
unassignCompensationPlanningCycleAdmin($id, $employee_id): \BhrSdk\Model\RemoveCycleAdminSelfResponse
```

Unassign Cycle Admin

Remove a cycle admin by internal employee ID. Full account admins cannot be removed.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$employee_id = 'employee_id_example'; // string | The internal employee ID of the cycle admin to remove.

try {
    $result = $apiInstance->unassignCompensationPlanningCycleAdmin($id, $employee_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->unassignCompensationPlanningCycleAdmin: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **employee_id** | **string**| The internal employee ID of the cycle admin to remove. | |

### Return type

[**\BhrSdk\Model\RemoveCycleAdminSelfResponse**](../Model/RemoveCycleAdminSelfResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unassignCompensationPlanningCycleApprovalEmployee()`

```php
unassignCompensationPlanningCycleApprovalEmployee($id, $employee_id, $group_by): \BhrSdk\Model\GroupedApprovalFlowsViewObject
```

Unassign from Approval Flow

Remove an employee from all approval chains for a specific cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$employee_id = 'employee_id_example'; // string | The internal employee ID of the employee to remove from the approval flow.
$group_by = 'group_by_example'; // string | Optional grouping for returned flows (e.g. department)

try {
    $result = $apiInstance->unassignCompensationPlanningCycleApprovalEmployee($id, $employee_id, $group_by);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->unassignCompensationPlanningCycleApprovalEmployee: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **employee_id** | **string**| The internal employee ID of the employee to remove from the approval flow. | |
| **group_by** | **string**| Optional grouping for returned flows (e.g. department) | [optional] |

### Return type

[**\BhrSdk\Model\GroupedApprovalFlowsViewObject**](../Model/GroupedApprovalFlowsViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unassignCompensationPlanningCycleEmployees()`

```php
unassignCompensationPlanningCycleEmployees($id, $unassign_compensation_planning_cycle_employees_request)
```

Unassign Employees from Cycle

Remove employees from a compensation planning cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$unassign_compensation_planning_cycle_employees_request = new \BhrSdk\Model\UnassignCompensationPlanningCycleEmployeesRequest(); // \BhrSdk\Model\UnassignCompensationPlanningCycleEmployeesRequest | Internal employee IDs to remove

try {
    $apiInstance->unassignCompensationPlanningCycleEmployees($id, $unassign_compensation_planning_cycle_employees_request);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->unassignCompensationPlanningCycleEmployees: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **unassign_compensation_planning_cycle_employees_request** | [**\BhrSdk\Model\UnassignCompensationPlanningCycleEmployeesRequest**](../Model/UnassignCompensationPlanningCycleEmployeesRequest.md)| Internal employee IDs to remove | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCompensationPlanningCycle()`

```php
updateCompensationPlanningCycle($id, $details_and_currency_request_data_object): \BhrSdk\Model\DetailsAndCurrencyResponseDataObject
```

Update Compensation Planning Cycle

Update compensation planning cycle details and currency settings.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$details_and_currency_request_data_object = new \BhrSdk\Model\DetailsAndCurrencyRequestDataObject(); // \BhrSdk\Model\DetailsAndCurrencyRequestDataObject | Cycle details and currency settings to update

try {
    $result = $apiInstance->updateCompensationPlanningCycle($id, $details_and_currency_request_data_object);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->updateCompensationPlanningCycle: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **details_and_currency_request_data_object** | [**\BhrSdk\Model\DetailsAndCurrencyRequestDataObject**](../Model/DetailsAndCurrencyRequestDataObject.md)| Cycle details and currency settings to update | |

### Return type

[**\BhrSdk\Model\DetailsAndCurrencyResponseDataObject**](../Model/DetailsAndCurrencyResponseDataObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCompensationPlanningCycleApprovalFlow()`

```php
updateCompensationPlanningCycleApprovalFlow($id, $template_id, $update_compensation_planning_cycle_approval_flow_request, $group_by): \BhrSdk\Model\GroupedApprovalFlowsViewObject
```

Update Approval Flow

Update an approval flow for a compensation planning cycle. Allows modifying recommenders and approvers for a specific approval flow template.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$template_id = 'template_id_example'; // string
$update_compensation_planning_cycle_approval_flow_request = new \BhrSdk\Model\UpdateCompensationPlanningCycleApprovalFlowRequest(); // \BhrSdk\Model\UpdateCompensationPlanningCycleApprovalFlowRequest
$group_by = 'group_by_example'; // string | Optional grouping for returned flows (e.g. department)

try {
    $result = $apiInstance->updateCompensationPlanningCycleApprovalFlow($id, $template_id, $update_compensation_planning_cycle_approval_flow_request, $group_by);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->updateCompensationPlanningCycleApprovalFlow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **template_id** | **string**|  | |
| **update_compensation_planning_cycle_approval_flow_request** | [**\BhrSdk\Model\UpdateCompensationPlanningCycleApprovalFlowRequest**](../Model/UpdateCompensationPlanningCycleApprovalFlowRequest.md)|  | |
| **group_by** | **string**| Optional grouping for returned flows (e.g. department) | [optional] |

### Return type

[**\BhrSdk\Model\GroupedApprovalFlowsViewObject**](../Model/GroupedApprovalFlowsViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCompensationPlanningCycleBudgetBreakdown()`

```php
updateCompensationPlanningCycleBudgetBreakdown($id, $update_compensation_planning_cycle_budget_breakdown_request_inner)
```

Update Budget Breakdown

Save budget breakdown for a compensation planning cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$update_compensation_planning_cycle_budget_breakdown_request_inner = array(new \BhrSdk\Model\UpdateCompensationPlanningCycleBudgetBreakdownRequestInner()); // \BhrSdk\Model\UpdateCompensationPlanningCycleBudgetBreakdownRequestInner[] | Budget breakdown data

try {
    $apiInstance->updateCompensationPlanningCycleBudgetBreakdown($id, $update_compensation_planning_cycle_budget_breakdown_request_inner);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->updateCompensationPlanningCycleBudgetBreakdown: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **update_compensation_planning_cycle_budget_breakdown_request_inner** | [**\BhrSdk\Model\UpdateCompensationPlanningCycleBudgetBreakdownRequestInner[]**](../Model/UpdateCompensationPlanningCycleBudgetBreakdownRequestInner.md)| Budget breakdown data | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCompensationPlanningCycleBudgetGuidelines()`

```php
updateCompensationPlanningCycleBudgetGuidelines($id, $update_compensation_planning_cycle_budget_guidelines_request): \BhrSdk\Model\BudgetGuidelinesView
```

Update Budget Guidelines

Save budget guidelines for a compensation planning cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$update_compensation_planning_cycle_budget_guidelines_request = new \BhrSdk\Model\UpdateCompensationPlanningCycleBudgetGuidelinesRequest(); // \BhrSdk\Model\UpdateCompensationPlanningCycleBudgetGuidelinesRequest | Budget guideline settings

try {
    $result = $apiInstance->updateCompensationPlanningCycleBudgetGuidelines($id, $update_compensation_planning_cycle_budget_guidelines_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->updateCompensationPlanningCycleBudgetGuidelines: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **update_compensation_planning_cycle_budget_guidelines_request** | [**\BhrSdk\Model\UpdateCompensationPlanningCycleBudgetGuidelinesRequest**](../Model/UpdateCompensationPlanningCycleBudgetGuidelinesRequest.md)| Budget guideline settings | |

### Return type

[**\BhrSdk\Model\BudgetGuidelinesView**](../Model/BudgetGuidelinesView.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCompensationPlanningCycleChangeCommTemplate()`

```php
updateCompensationPlanningCycleChangeCommTemplate($id, $update_compensation_planning_cycle_change_comm_template_request): \BhrSdk\Model\SaveChangeCommTemplateResponse
```

Update Change Comm Template

Save the change communication email template for a compensation planning cycle.  Only applies to a cycle whose letter is a single message. On a cycle assembled from sections the letter body lives in those section rows, so this route returns 409 with `stringErrorCode` `CHANGE_COMM_SECTIONS_OWN_LETTER` and writes nothing at all, including the subject. Check `hasSections` on the `change_comm` GET to tell the two apart before writing.  A successful save also marks the cycle's change communications reviewed, which the launch route requires before it will move a cycle to Live. Supplying the letter body counts as having read it, so a cycle created and authored entirely through this API can be launched without a visit to the web UI. Only a save that succeeds and supplies something to read does this: a 409, a rejected request, a failed write, or a save whose subject and body are both empty leaves the cycle unreviewed. Clearing a letter is still allowed and still returns 200, but it cannot stand in for having read one, so a cycle cleared this way will refuse to launch until a real letter is saved. Re-saving is harmless and keeps the original review time. The response is unchanged either way.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$update_compensation_planning_cycle_change_comm_template_request = new \BhrSdk\Model\UpdateCompensationPlanningCycleChangeCommTemplateRequest(); // \BhrSdk\Model\UpdateCompensationPlanningCycleChangeCommTemplateRequest

try {
    $result = $apiInstance->updateCompensationPlanningCycleChangeCommTemplate($id, $update_compensation_planning_cycle_change_comm_template_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->updateCompensationPlanningCycleChangeCommTemplate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **update_compensation_planning_cycle_change_comm_template_request** | [**\BhrSdk\Model\UpdateCompensationPlanningCycleChangeCommTemplateRequest**](../Model/UpdateCompensationPlanningCycleChangeCommTemplateRequest.md)|  | |

### Return type

[**\BhrSdk\Model\SaveChangeCommTemplateResponse**](../Model/SaveChangeCommTemplateResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCompensationPlanningCycleFinalApprover()`

```php
updateCompensationPlanningCycleFinalApprover($id, $employee_id, $group_by): \BhrSdk\Model\GroupedApprovalFlowsViewObject
```

Update Final Approver

Set or update the final approver for all approval flows in a cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$employee_id = 'employee_id_example'; // string | The internal employee ID of the employee to set as final approver.
$group_by = 'group_by_example'; // string | Optional grouping for returned flows (e.g. department)

try {
    $result = $apiInstance->updateCompensationPlanningCycleFinalApprover($id, $employee_id, $group_by);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->updateCompensationPlanningCycleFinalApprover: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **employee_id** | **string**| The internal employee ID of the employee to set as final approver. | |
| **group_by** | **string**| Optional grouping for returned flows (e.g. department) | [optional] |

### Return type

[**\BhrSdk\Model\GroupedApprovalFlowsViewObject**](../Model/GroupedApprovalFlowsViewObject.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCompensationPlanningCycleRecommendations()`

```php
updateCompensationPlanningCycleRecommendations($id, $update_compensation_planning_cycle_recommendations_request): \BhrSdk\Model\SaveRecommendationResponse
```

Update Recommendations

Save compensation recommendations for an employee in a cycle.  OAuth Scopes: planning_cycles.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\CompensationPlanningApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int
$update_compensation_planning_cycle_recommendations_request = new \BhrSdk\Model\UpdateCompensationPlanningCycleRecommendationsRequest(); // \BhrSdk\Model\UpdateCompensationPlanningCycleRecommendationsRequest

try {
    $result = $apiInstance->updateCompensationPlanningCycleRecommendations($id, $update_compensation_planning_cycle_recommendations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CompensationPlanningApi->updateCompensationPlanningCycleRecommendations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**|  | |
| **update_compensation_planning_cycle_recommendations_request** | [**\BhrSdk\Model\UpdateCompensationPlanningCycleRecommendationsRequest**](../Model/UpdateCompensationPlanningCycleRecommendationsRequest.md)|  | |

### Return type

[**\BhrSdk\Model\SaveRecommendationResponse**](../Model/SaveRecommendationResponse.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
