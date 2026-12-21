# # TimeOffUpdateRequestV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**category_id** | **int** | The id of the time off category for the request. | [optional]
**start_date** | **\DateTime** | The date the time off starts, in ISO 8601 format (YYYY-MM-DD). | [optional]
**end_date** | **\DateTime** | The date the time off ends (inclusive), in ISO 8601 format (YYYY-MM-DD). | [optional]
**employee_note** | **string** | A note from the requester. Pass null to clear it. Maximum 1024 characters. | [optional]
**daily_amounts** | [**\BhrSdk\Model\TimeOffRequestDailyAmountV1[]**](TimeOffRequestDailyAmountV1.md) | The per-day amounts of time off requested, each within the request date range. Replaces the existing breakdown entirely, and restates the total amount with it. Required whenever &#x60;startDate&#x60; or &#x60;endDate&#x60; changes. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
