# # TimeOffRequestV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The unique identifier for the time off request. | [optional] [readonly]
**employee_id** | **int** | The id of the employee requesting time off. | [optional]
**category_id** | **int** | The id of the time off category for the request. | [optional]
**start_date** | **\DateTime** | The date the time off starts, in ISO 8601 format (YYYY-MM-DD). | [optional]
**end_date** | **\DateTime** | The date the time off ends, in ISO 8601 format (YYYY-MM-DD). | [optional]
**amount** | **float** | The amount of time off requested, measured in the unit defined by the time off category (e.g. 3.5 days if the unit is days, or 3.5 hours if the unit is hours). | [optional]
**unit** | **string** | The unit of measurement for the time off request. | [optional]
**status** | **string** | The status of the time off request. | [optional]
**requested_at** | **\DateTime** | UTC timestamp when the time off request was requested. | [optional] [readonly]
**daily_amounts** | [**\BhrSdk\Model\TimeOffRequestDailyAmountV1[]**](TimeOffRequestDailyAmountV1.md) | The amount of time off requested per day. | [optional] [readonly]
**employee_note** | **string** | The free-form note left by the employee who requested the time off. Null when never set. | [optional]
**manager_note** | **string** | The manager&#39;s note left when the request was approved or denied. Null when never set. | [optional]
**status_updated_at** | **\DateTime** | UTC timestamp when the status was last updated. Null when the status has never changed. | [optional] [readonly]
**status_updated_by** | **int** | The id of the user who last updated the status. Null when the status has never changed. | [optional] [readonly]
**_links** | [**array<string,\BhrSdk\Model\AvailableAction>**](AvailableAction.md) | The state transitions available to the caller for this request. Only present when the request was made with &#x60;returnActions&#x3D;true&#x60;. &#x60;self&#x60; is always present when the block is returned, and the absence of a transition is authoritative: calling it anyway returns 403 or 409. | [optional] [readonly]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
