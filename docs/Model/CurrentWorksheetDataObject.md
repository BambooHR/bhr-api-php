# # CurrentWorksheetDataObject

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | The type of worksheet (e.g., \&quot;recommendation\&quot;) | [optional]
**cycle_id** | **string** | The ID of the compensation cycle | [optional]
**cycle_name** | **string** | The name of the compensation cycle | [optional]
**cycle_currency_code** | **string** | The currency code for the cycle (e.g., \&quot;USD\&quot;) | [optional]
**cycle_status** | **string** | The status of the compensation cycle | [optional]
**cycle_completed_date** | **string** | The completed date of the compensation cycle | [optional]
**cycle_effective_date** | **string** | The effective date of the compensation cycle | [optional]
**cycle_start_date** | **string** | The start date of the compensation cycle | [optional]
**cycle_end_date** | **string** | The end date of the compensation cycle | [optional]
**recommendations_due_date** | **string** | The due date for recommendations | [optional]
**approvals_due_date** | **string** | The due date for approvals | [optional]
**my_cycle_budget** | **float** | The budget allocated for the cycle | [optional]
**guidelines** | [**\BhrSdk\Model\BudgetGuidelinesDataObject**](BudgetGuidelinesDataObject.md) | Budget guidelines for the cycle | [optional]
**salary_included** | **bool** | Whether salary is included in the compensation cycle | [optional]
**bonus_included** | **bool** | Whether bonus is included in the compensation cycle | [optional]
**equity_included** | **bool** | Whether equity is included in the compensation cycle | [optional]
**currency_conversion_rates** | [**\BhrSdk\Model\CurrencyConversionRateResponse[]**](CurrencyConversionRateResponse.md) | List of currency conversion rates. rate is null when the rate could not be fetched. | [optional]
**employee_details** | [**array<string,\BhrSdk\Model\RecommenderApproverEmployeeDetailDataObject>**](RecommenderApproverEmployeeDetailDataObject.md) | Map of employee details indexed by employee ID | [optional]
**approval_flows** | [**\BhrSdk\Model\WorksheetApprovalFlowDataObject[]**](WorksheetApprovalFlowDataObject.md) | List of approval flows for the worksheet | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
