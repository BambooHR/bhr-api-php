# # TrainingRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The ID of the training record. | [optional]
**employee_id** | **string** | The internal employee ID of the employee associated with the training, returned as a string. | [optional]
**completed** | **\DateTime** | Completed is a date in the format yyyy-mm-dd. | [optional]
**notes** | **string** | Notes left on the training record. Null when not set. | [optional]
**instructor** | **string** | Name of the instructor. Null when not set or when disabled by company training settings. | [optional]
**credits** | **string** | Credits earned for the training record, returned as a string. Null when not set or when disabled by company training settings. | [optional]
**hours** | **string** | Hours associated with the training record, returned as a string. Null when not set or when disabled by company training settings. | [optional]
**cost** | **string** | The cost in the format &#39;{amount} {currency}&#39;, e.g. &#39;50.00 USD&#39;. May be null or empty string when not set. | [optional]
**type** | [**\BhrSdk\Model\TrainingRecordType**](TrainingRecordType.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
