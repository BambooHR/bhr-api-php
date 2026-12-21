# # SchedulingSchedulingEvaluationFindingV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ref** | **string** | Opaque reference to this finding within the evaluation. It is not a durable ID and does not match equivalent findings across evaluations. |
**coverage_ref** | **string** | The &#x60;ref&#x60; of the coverage entry that produced this finding. |
**type** | **string** | The payload family. An open-ended string. Known values: &#x60;VIOLATION&#x60;. |
**code** | **string** | The specific payload within the type. An open-ended string. Known values: &#x60;ASSIGNMENT_OVERLAP&#x60;, &#x60;EMPLOYEE_NOT_ACTIVE&#x60;. |
**subjects** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationSubjectV1[]**](SchedulingSchedulingEvaluationSubjectV1.md) | The subjects this finding concerns. |
**period** | [**\BhrSdk\Model\SchedulingSchedulingEvaluationPeriodV1**](SchedulingSchedulingEvaluationPeriodV1.md) | The interval the finding reports. Present for time-based findings, including every &#x60;ASSIGNMENT_OVERLAP&#x60;. | [optional]
**treatment** | **string** | How the decision&#39;s action policy treats this finding. Without an action policy it is &#x60;INFORMATIONAL&#x60;. An open-ended string. Known values: &#x60;BLOCKING&#x60;. |
**details** | **object** | The payload, with a schema identified by &#x60;type&#x60; and &#x60;code&#x60;. &#x60;VIOLATION&#x60;/&#x60;ASSIGNMENT_OVERLAP&#x60; uses &#x60;Scheduling-AssignmentOverlapFindingDetails-V1&#x60;, and &#x60;VIOLATION&#x60;/&#x60;EMPLOYEE_NOT_ACTIVE&#x60; uses &#x60;Scheduling-EmployeeNotActiveFindingDetails-V1&#x60;. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
