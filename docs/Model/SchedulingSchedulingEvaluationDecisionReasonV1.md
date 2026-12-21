# # SchedulingSchedulingEvaluationDecisionReasonV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**code** | **string** | Why the decision has its outcome. Show generic text for an unknown value, and still honor the outcome. A reason the caller may not see is &#x60;RESTRICTED_REASON&#x60;, which references nothing. An open-ended string. Known values: &#x60;ASSIGNMENT_OVERLAP&#x60;, &#x60;EMPLOYEE_NOT_ACTIVE&#x60;, &#x60;RESTRICTED_REASON&#x60;. |
**finding_refs** | **string[]** | The &#x60;ref&#x60;s of the findings behind this reason. Omitted when the reason references no finding. | [optional]
**coverage_refs** | **string[]** | The &#x60;ref&#x60;s of the coverage entries behind this reason. Omitted when the reason references no coverage entry. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
