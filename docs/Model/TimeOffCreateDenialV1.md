# # TimeOffCreateDenialV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**manager_note** | **string** | An optional note recorded on the request by the approver. Maximum 1024 characters. | [optional]
**bypass** | **bool** | Changes who may deny, not what denying does. A denial always discards the remaining approval steps, so the request ends in DENIED either way. When false the caller must be a current approver on the chain; when true the caller is instead authorized by permission to bypass the remaining approvers. Denying while off the current step without this flag returns 409. | [optional] [default to false]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
