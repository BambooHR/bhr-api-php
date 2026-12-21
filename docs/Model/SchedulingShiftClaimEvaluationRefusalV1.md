# # SchedulingShiftClaimEvaluationRefusalV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | Problem type URI identifying the error category | [optional]
**title** | **string** | Short, human-readable summary of the problem type | [optional]
**status** | **int** | HTTP status code for the error | [optional]
**detail** | **string** | Detailed, human-readable explanation specific to this occurrence of the problem | [optional]
**instance** | **string** | URI reference that identifies the specific occurrence of the problem | [optional]
**code** | **string** | The refusal category: &#x60;assignment_evaluation_blocked&#x60;, or &#x60;assignment_evaluation_undetermined&#x60; when the evaluation could not be completed. |
**fields** | **array<string,string>** |  | [optional]
**evaluation** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationV1**](SchedulingSchedulingEvaluationV1.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
