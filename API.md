# Cloud API reference

Resource methods from the pinned OpenAPI contracts. Each heading links to the PHP signatures.

## [applications()](src/Resources/Applications.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listApplications()`](docs/reference/Applications.md#applications-listapplications) | `GET /applications` |
| [`createApplication()`](docs/reference/Applications.md#applications-createapplication) | `POST /applications` |
| [`deleteApplication()`](docs/reference/Applications.md#applications-deleteapplication) | `DELETE /applications/{application}` |
| [`getApplication()`](docs/reference/Applications.md#applications-getapplication) | `GET /applications/{application}` |
| [`updateApplication()`](docs/reference/Applications.md#applications-updateapplication) | `PATCH /applications/{application}` |
| [`deleteApplicationAvatar()`](docs/reference/Applications.md#applications-deleteapplicationavatar) | `DELETE /applications/{application}/avatar` |
| [`uploadApplicationAvatar()`](docs/reference/Applications.md#applications-uploadapplicationavatar) | `POST /applications/{application}/avatar` |

## [backgroundProcesses()](src/Resources/BackgroundProcesses.php)

| Method | HTTP endpoint |
| --- | --- |
| [`deleteBackgroundProcess()`](docs/reference/BackgroundProcesses.md#backgroundprocesses-deletebackgroundprocess) | `DELETE /background-processes/{backgroundProcess}` |
| [`getBackgroundProcess()`](docs/reference/BackgroundProcesses.md#backgroundprocesses-getbackgroundprocess) | `GET /background-processes/{backgroundProcess}` |
| [`updateBackgroundProcess()`](docs/reference/BackgroundProcesses.md#backgroundprocesses-updatebackgroundprocess) | `PATCH /background-processes/{backgroundProcess}` |
| [`listBackgroundProcesses()`](docs/reference/BackgroundProcesses.md#backgroundprocesses-listbackgroundprocesses) | `GET /instances/{instance}/background-processes` |
| [`createBackgroundProcess()`](docs/reference/BackgroundProcesses.md#backgroundprocesses-createbackgroundprocess) | `POST /instances/{instance}/background-processes` |

## [bucketKeys()](src/Resources/BucketKeys.php)

| Method | HTTP endpoint |
| --- | --- |
| [`deleteObjectStorageKey()`](docs/reference/BucketKeys.md#bucketkeys-deleteobjectstoragekey) | `DELETE /bucket-keys/{filesystemKey}` |
| [`getObjectStorageKey()`](docs/reference/BucketKeys.md#bucketkeys-getobjectstoragekey) | `GET /bucket-keys/{filesystemKey}` |
| [`updateObjectStorageKey()`](docs/reference/BucketKeys.md#bucketkeys-updateobjectstoragekey) | `PATCH /bucket-keys/{filesystemKey}` |
| [`listObjectStorageKeys()`](docs/reference/BucketKeys.md#bucketkeys-listobjectstoragekeys) | `GET /buckets/{filesystem}/keys` |
| [`createObjectStorageKey()`](docs/reference/BucketKeys.md#bucketkeys-createobjectstoragekey) | `POST /buckets/{filesystem}/keys` |

## [caches()](src/Resources/Caches.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listCaches()`](docs/reference/Caches.md#caches-listcaches) | `GET /caches` |
| [`createCache()`](docs/reference/Caches.md#caches-createcache) | `POST /caches` |
| [`listCacheTypes()`](docs/reference/Caches.md#caches-listcachetypes) | `GET /caches/types` |
| [`deleteCache()`](docs/reference/Caches.md#caches-deletecache) | `DELETE /caches/{cache}` |
| [`getCache()`](docs/reference/Caches.md#caches-getcache) | `GET /caches/{cache}` |
| [`updateCache()`](docs/reference/Caches.md#caches-updatecache) | `PATCH /caches/{cache}` |
| [`getCacheMetrics()`](docs/reference/Caches.md#caches-getcachemetrics) | `GET /caches/{cache}/metrics` |
| [`startCache()`](docs/reference/Caches.md#caches-startcache) | `POST /caches/{cache}/start` |
| [`stopCache()`](docs/reference/Caches.md#caches-stopcache) | `POST /caches/{cache}/stop` |

## [commands()](src/Resources/Commands.php)

| Method | HTTP endpoint |
| --- | --- |
| [`getCommand()`](docs/reference/Commands.md#commands-getcommand) | `GET /commands/{command}` |
| [`listCommands()`](docs/reference/Commands.md#commands-listcommands) | `GET /environments/{environment}/commands` |
| [`runCommand()`](docs/reference/Commands.md#commands-runcommand) | `POST /environments/{environment}/commands` |

## [databaseClusters()](src/Resources/DatabaseClusters.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listDatabaseClusters()`](docs/reference/DatabaseClusters.md#databaseclusters-listdatabaseclusters) | `GET /databases/clusters` |
| [`createDatabaseCluster()`](docs/reference/DatabaseClusters.md#databaseclusters-createdatabasecluster) | `POST /databases/clusters` |
| [`deleteDatabaseCluster()`](docs/reference/DatabaseClusters.md#databaseclusters-deletedatabasecluster) | `DELETE /databases/clusters/{database}` |
| [`getDatabaseCluster()`](docs/reference/DatabaseClusters.md#databaseclusters-getdatabasecluster) | `GET /databases/clusters/{database}` |
| [`updateDatabaseCluster()`](docs/reference/DatabaseClusters.md#databaseclusters-updatedatabasecluster) | `PATCH /databases/clusters/{database}` |
| [`getDatabaseClusterMetrics()`](docs/reference/DatabaseClusters.md#databaseclusters-getdatabaseclustermetrics) | `GET /databases/clusters/{database}/metrics` |
| [`startDatabaseCluster()`](docs/reference/DatabaseClusters.md#databaseclusters-startdatabasecluster) | `POST /databases/clusters/{database}/start` |
| [`stopDatabaseCluster()`](docs/reference/DatabaseClusters.md#databaseclusters-stopdatabasecluster) | `POST /databases/clusters/{database}/stop` |
| [`listDatabasePresets()`](docs/reference/DatabaseClusters.md#databaseclusters-listdatabasepresets) | `GET /databases/presets` |
| [`listDatabaseTypes()`](docs/reference/DatabaseClusters.md#databaseclusters-listdatabasetypes) | `GET /databases/types` |

## [databaseRestores()](src/Resources/DatabaseRestores.php)

| Method | HTTP endpoint |
| --- | --- |
| [`createADatabaseRestore()`](docs/reference/DatabaseRestores.md#databaserestores-createadatabaserestore) | `POST /databases/clusters/{database}/restore` |

## [databaseSnapshots()](src/Resources/DatabaseSnapshots.php)

| Method | HTTP endpoint |
| --- | --- |
| [`deleteADatabaseSnapshot()`](docs/reference/DatabaseSnapshots.md#databasesnapshots-deleteadatabasesnapshot) | `DELETE /database-snapshots/{databaseSnapshot}` |
| [`getADatabaseSnapshot()`](docs/reference/DatabaseSnapshots.md#databasesnapshots-getadatabasesnapshot) | `GET /database-snapshots/{databaseSnapshot}` |
| [`listDatabaseSnapshots()`](docs/reference/DatabaseSnapshots.md#databasesnapshots-listdatabasesnapshots) | `GET /databases/clusters/{database}/snapshots` |
| [`createADatabaseSnapshot()`](docs/reference/DatabaseSnapshots.md#databasesnapshots-createadatabasesnapshot) | `POST /databases/clusters/{database}/snapshots` |

## [databaseUsers()](src/Resources/DatabaseUsers.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listDatabaseUsers()`](docs/reference/DatabaseUsers.md#databaseusers-listdatabaseusers) | `GET /databases/clusters/{database}/users` |
| [`createADatabaseUser()`](docs/reference/DatabaseUsers.md#databaseusers-createadatabaseuser) | `POST /databases/clusters/{database}/users` |
| [`deleteADatabaseUser()`](docs/reference/DatabaseUsers.md#databaseusers-deleteadatabaseuser) | `DELETE /databases/clusters/{database}/users/{databaseUser}` |
| [`getADatabaseUser()`](docs/reference/DatabaseUsers.md#databaseusers-getadatabaseuser) | `GET /databases/clusters/{database}/users/{databaseUser}` |
| [`updateADatabaseUser()`](docs/reference/DatabaseUsers.md#databaseusers-updateadatabaseuser) | `PATCH /databases/clusters/{database}/users/{databaseUser}` |

## [databases()](src/Resources/Databases.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listDatabases()`](docs/reference/Databases.md#databases-listdatabases) | `GET /databases/clusters/{database}/databases` |
| [`createADatabase()`](docs/reference/Databases.md#databases-createadatabase) | `POST /databases/clusters/{database}/databases` |
| [`deleteADatabase()`](docs/reference/Databases.md#databases-deleteadatabase) | `DELETE /databases/clusters/{database}/databases/{schema}` |
| [`getADatabase()`](docs/reference/Databases.md#databases-getadatabase) | `GET /databases/clusters/{database}/databases/{schema}` |

## [databasesLegacy()](src/Resources/DatabasesLegacy.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listDatabases()`](docs/reference/DatabasesLegacy.md#databaseslegacy-listdatabases) | `GET /databases` |
| [`createDatabase()`](docs/reference/DatabasesLegacy.md#databaseslegacy-createdatabase) | `POST /databases` |
| [`deleteDatabase()`](docs/reference/DatabasesLegacy.md#databaseslegacy-deletedatabase) | `DELETE /databases/{database}` |
| [`getDatabase()`](docs/reference/DatabasesLegacy.md#databaseslegacy-getdatabase) | `GET /databases/{database}` |
| [`updateDatabase()`](docs/reference/DatabasesLegacy.md#databaseslegacy-updatedatabase) | `PATCH /databases/{database}` |

## [dedicatedClusters()](src/Resources/DedicatedClusters.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listDedicatedClusters()`](docs/reference/DedicatedClusters.md#dedicatedclusters-listdedicatedclusters) | `GET /dedicated-clusters` |

## [deployments()](src/Resources/Deployments.php)

| Method | HTTP endpoint |
| --- | --- |
| [`getDeployment()`](docs/reference/Deployments.md#deployments-getdeployment) | `GET /deployments/{deployment}` |
| [`getDeploymentLogs()`](docs/reference/Deployments.md#deployments-getdeploymentlogs) | `GET /deployments/{deployment}/logs` |
| [`listDeployments()`](docs/reference/Deployments.md#deployments-listdeployments) | `GET /environments/{environment}/deployments` |
| [`initiateDeployment()`](docs/reference/Deployments.md#deployments-initiatedeployment) | `POST /environments/{environment}/deployments` |
| [`listQueuedDeployments()`](docs/reference/Deployments.md#deployments-listqueueddeployments) | `GET /environments/{environment}/queued-deployments` |
| [`getQueuedDeployment()`](docs/reference/Deployments.md#deployments-getqueueddeployment) | `GET /queued-deployments/{queuedDeployment}` |

## [domains()](src/Resources/Domains.php)

| Method | HTTP endpoint |
| --- | --- |
| [`deleteDomain()`](docs/reference/Domains.md#domains-deletedomain) | `DELETE /domains/{domain}` |
| [`getDomain()`](docs/reference/Domains.md#domains-getdomain) | `GET /domains/{domain}` |
| [`updateDomain()`](docs/reference/Domains.md#domains-updatedomain) | `PATCH /domains/{domain}` |
| [`verifyADomain()`](docs/reference/Domains.md#domains-verifyadomain) | `POST /domains/{domain}/verify` |
| [`listDomains()`](docs/reference/Domains.md#domains-listdomains) | `GET /environments/{environment}/domains` |
| [`createDomain()`](docs/reference/Domains.md#domains-createdomain) | `POST /environments/{environment}/domains` |

## [edgeNetworks()](src/Resources/EdgeNetworks.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listEdgeNetworks()`](docs/reference/EdgeNetworks.md#edgenetworks-listedgenetworks) | `GET /edge-networks` |
| [`listRulesets()`](docs/reference/EdgeNetworks.md#edgenetworks-listrulesets) | `GET /edge-networks/{edgeNetwork}/rulesets` |
| [`getARuleset()`](docs/reference/EdgeNetworks.md#edgenetworks-getaruleset) | `GET /edge-networks/{edgeNetwork}/rulesets/{ruleset}` |
| [`listRules()`](docs/reference/EdgeNetworks.md#edgenetworks-listrules) | `GET /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules` |
| [`createARule()`](docs/reference/EdgeNetworks.md#edgenetworks-createarule) | `POST /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules` |
| [`deleteARule()`](docs/reference/EdgeNetworks.md#edgenetworks-deletearule) | `DELETE /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules/{rule}` |
| [`getARule()`](docs/reference/EdgeNetworks.md#edgenetworks-getarule) | `GET /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules/{rule}` |
| [`updateARule()`](docs/reference/EdgeNetworks.md#edgenetworks-updatearule) | `PATCH /edge-networks/{edgeNetwork}/rulesets/{ruleset}/rules/{rule}` |

## [email()](src/Resources/Email.php)

| Method | HTTP endpoint |
| --- | --- |
| [`detachResendFromEnvironment()`](docs/reference/Email.md#email-detachresendfromenvironment) | `DELETE /environments/{environment}/resend` |
| [`updateEnvironmentResendSender()`](docs/reference/Email.md#email-updateenvironmentresendsender) | `PATCH /environments/{environment}/resend` |
| [`attachResendToEnvironment()`](docs/reference/Email.md#email-attachresendtoenvironment) | `POST /environments/{environment}/resend` |
| [`listReusableSendingKeys()`](docs/reference/Email.md#email-listreusablesendingkeys) | `GET /environments/{environment}/resend/keys` |
| [`listSendingDomains()`](docs/reference/Email.md#email-listsendingdomains) | `GET /resend/domains` |

## [environments()](src/Resources/Environments.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listEnvironments()`](docs/reference/Environments.md#environments-listenvironments) | `GET /applications/{application}/environments` |
| [`createEnvironment()`](docs/reference/Environments.md#environments-createenvironment) | `POST /applications/{application}/environments` |
| [`deleteEnvironment()`](docs/reference/Environments.md#environments-deleteenvironment) | `DELETE /environments/{environment}` |
| [`getEnvironment()`](docs/reference/Environments.md#environments-getenvironment) | `GET /environments/{environment}` |
| [`updateEnvironment()`](docs/reference/Environments.md#environments-updateenvironment) | `PATCH /environments/{environment}` |
| [`disableEnvironmentErrorMonitoring()`](docs/reference/Environments.md#environments-disableenvironmenterrormonitoring) | `DELETE /environments/{environment}/error-monitoring` |
| [`updateEnvironmentErrorMonitoring()`](docs/reference/Environments.md#environments-updateenvironmenterrormonitoring) | `PATCH /environments/{environment}/error-monitoring` |
| [`enableEnvironmentErrorMonitoring()`](docs/reference/Environments.md#environments-enableenvironmenterrormonitoring) | `POST /environments/{environment}/error-monitoring` |
| [`disableEnvironmentInternalNetworking()`](docs/reference/Environments.md#environments-disableenvironmentinternalnetworking) | `DELETE /environments/{environment}/internal-networking` |
| [`updateEnvironmentInternalNetworking()`](docs/reference/Environments.md#environments-updateenvironmentinternalnetworking) | `PATCH /environments/{environment}/internal-networking` |
| [`enableEnvironmentInternalNetworking()`](docs/reference/Environments.md#environments-enableenvironmentinternalnetworking) | `POST /environments/{environment}/internal-networking` |
| [`listEnvironmentLogs()`](docs/reference/Environments.md#environments-listenvironmentlogs) | `GET /environments/{environment}/logs` |
| [`getEnvironmentMetrics()`](docs/reference/Environments.md#environments-getenvironmentmetrics) | `GET /environments/{environment}/metrics` |
| [`listOpenPullRequests()`](docs/reference/Environments.md#environments-listopenpullrequests) | `GET /environments/{environment}/open-pull-requests` |
| [`createPullRequestPreview()`](docs/reference/Environments.md#environments-createpullrequestpreview) | `POST /environments/{environment}/open-pull-requests/{number}/preview` |
| [`clearEnvironmentPrimaryDomain()`](docs/reference/Environments.md#environments-clearenvironmentprimarydomain) | `DELETE /environments/{environment}/primary-domain` |
| [`setEnvironmentPrimaryDomain()`](docs/reference/Environments.md#environments-setenvironmentprimarydomain) | `PUT /environments/{environment}/primary-domain` |
| [`purgeEdgeCache()`](docs/reference/Environments.md#environments-purgeedgecache) | `POST /environments/{environment}/purge-edge-cache` |
| [`attachSecretsToEnvironment()`](docs/reference/Environments.md#environments-attachsecretstoenvironment) | `POST /environments/{environment}/secrets` |
| [`detachSecretFromEnvironment()`](docs/reference/Environments.md#environments-detachsecretfromenvironment) | `DELETE /environments/{environment}/secrets/{secret}` |
| [`startEnvironment()`](docs/reference/Environments.md#environments-startenvironment) | `POST /environments/{environment}/start` |
| [`stopEnvironment()`](docs/reference/Environments.md#environments-stopenvironment) | `POST /environments/{environment}/stop` |
| [`updateVanityDomain()`](docs/reference/Environments.md#environments-updatevanitydomain) | `PUT /environments/{environment}/vanity-domain` |
| [`addEnvironmentVariables()`](docs/reference/Environments.md#environments-addenvironmentvariables) | `POST /environments/{environment}/variables` |
| [`deleteEnvironmentVariables()`](docs/reference/Environments.md#environments-deleteenvironmentvariables) | `POST /environments/{environment}/variables/delete` |

## [instances()](src/Resources/Instances.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listInstances()`](docs/reference/Instances.md#instances-listinstances) | `GET /environments/{environment}/instances` |
| [`createInstance()`](docs/reference/Instances.md#instances-createinstance) | `POST /environments/{environment}/instances` |
| [`listInstanceSizes()`](docs/reference/Instances.md#instances-listinstancesizes) | `GET /instances/sizes` |
| [`deleteInstance()`](docs/reference/Instances.md#instances-deleteinstance) | `DELETE /instances/{instance}` |
| [`getInstance()`](docs/reference/Instances.md#instances-getinstance) | `GET /instances/{instance}` |
| [`updateInstance()`](docs/reference/Instances.md#instances-updateinstance) | `PATCH /instances/{instance}` |
| [`setTheDefaultManagedQueue()`](docs/reference/Instances.md#instances-setthedefaultmanagedqueue) | `POST /instances/{instance}/default` |
| [`deleteManagedQueueFailedJobs()`](docs/reference/Instances.md#instances-deletemanagedqueuefailedjobs) | `DELETE /instances/{instance}/failed-jobs` |
| [`listManagedQueueFailedJobs()`](docs/reference/Instances.md#instances-listmanagedqueuefailedjobs) | `GET /instances/{instance}/failed-jobs` |
| [`deleteAManagedQueueFailedJob()`](docs/reference/Instances.md#instances-deleteamanagedqueuefailedjob) | `DELETE /instances/{instance}/failed-jobs/{jobId}` |
| [`retryAManagedQueueFailedJob()`](docs/reference/Instances.md#instances-retryamanagedqueuefailedjob) | `POST /instances/{instance}/failed-jobs/{jobId}/retry` |
| [`pauseAManagedQueue()`](docs/reference/Instances.md#instances-pauseamanagedqueue) | `POST /instances/{instance}/pause` |
| [`purgeAManagedQueue()`](docs/reference/Instances.md#instances-purgeamanagedqueue) | `POST /instances/{instance}/purge` |
| [`resumeAManagedQueue()`](docs/reference/Instances.md#instances-resumeamanagedqueue) | `POST /instances/{instance}/resume` |

## [meta()](src/Resources/Meta.php)

| Method | HTTP endpoint |
| --- | --- |
| [`submitAgentFeedback()`](docs/reference/Meta.md#meta-submitagentfeedback) | `POST /feedback` |
| [`getOrganization()`](docs/reference/Meta.md#meta-getorganization) | `GET /meta/organization` |
| [`listRegions()`](docs/reference/Meta.md#meta-listregions) | `GET /meta/regions` |
| [`revokeCurrentToken()`](docs/reference/Meta.md#meta-revokecurrenttoken) | `DELETE /meta/token` |
| [`getCurrentToken()`](docs/reference/Meta.md#meta-getcurrenttoken) | `GET /meta/token` |

## [modelGateway()](src/Resources/ModelGateway.php)

| Method | HTTP endpoint |
| --- | --- |
| [`getModelGatewayCredits()`](docs/reference/ModelGateway.md#modelgateway-getmodelgatewaycredits) | `GET /model-gateway/credits` |
| [`topUpModelGatewayCredits()`](docs/reference/ModelGateway.md#modelgateway-topupmodelgatewaycredits) | `POST /model-gateway/credits/top-ups` |
| [`listModelGatewayKeys()`](docs/reference/ModelGateway.md#modelgateway-listmodelgatewaykeys) | `GET /model-gateway/keys` |
| [`createModelGatewayKey()`](docs/reference/ModelGateway.md#modelgateway-createmodelgatewaykey) | `POST /model-gateway/keys` |
| [`revokeModelGatewayKey()`](docs/reference/ModelGateway.md#modelgateway-revokemodelgatewaykey) | `DELETE /model-gateway/keys/{modelGatewayKey}` |
| [`getModelGatewayKey()`](docs/reference/ModelGateway.md#modelgateway-getmodelgatewaykey) | `GET /model-gateway/keys/{modelGatewayKey}` |
| [`updateModelGatewayKey()`](docs/reference/ModelGateway.md#modelgateway-updatemodelgatewaykey) | `PATCH /model-gateway/keys/{modelGatewayKey}` |
| [`listModelGatewayRequests()`](docs/reference/ModelGateway.md#modelgateway-listmodelgatewayrequests) | `GET /model-gateway/logs` |
| [`getModelGatewayMetrics()`](docs/reference/ModelGateway.md#modelgateway-getmodelgatewaymetrics) | `GET /model-gateway/metrics` |
| [`listModelGatewayModels()`](docs/reference/ModelGateway.md#modelgateway-listmodelgatewaymodels) | `GET /model-gateway/models` |
| [`getModelGatewayModel()`](docs/reference/ModelGateway.md#modelgateway-getmodelgatewaymodel) | `GET /model-gateway/models/{model}` |

## [objectStorageBuckets()](src/Resources/ObjectStorageBuckets.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listObjectStorageBuckets()`](docs/reference/ObjectStorageBuckets.md#objectstoragebuckets-listobjectstoragebuckets) | `GET /buckets` |
| [`createObjectStorageBucket()`](docs/reference/ObjectStorageBuckets.md#objectstoragebuckets-createobjectstoragebucket) | `POST /buckets` |
| [`deleteObjectStorageBucket()`](docs/reference/ObjectStorageBuckets.md#objectstoragebuckets-deleteobjectstoragebucket) | `DELETE /buckets/{filesystem}` |
| [`getObjectStorageBucket()`](docs/reference/ObjectStorageBuckets.md#objectstoragebuckets-getobjectstoragebucket) | `GET /buckets/{filesystem}` |
| [`updateObjectStorageBucket()`](docs/reference/ObjectStorageBuckets.md#objectstoragebuckets-updateobjectstoragebucket) | `PATCH /buckets/{filesystem}` |

## [organizationDomains()](src/Resources/OrganizationDomains.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listOrganizationDomains()`](docs/reference/OrganizationDomains.md#organizationdomains-listorganizationdomains) | `GET /organization-domains` |
| [`getAnOrganizationDomain()`](docs/reference/OrganizationDomains.md#organizationdomains-getanorganizationdomain) | `GET /organization-domains/{organizationDomain}` |
| [`listDNSRecords()`](docs/reference/OrganizationDomains.md#organizationdomains-listdnsrecords) | `GET /organization-domains/{organizationDomain}/dns-records` |
| [`createADNSRecord()`](docs/reference/OrganizationDomains.md#organizationdomains-createadnsrecord) | `POST /organization-domains/{organizationDomain}/dns-records` |
| [`deleteADNSRecord()`](docs/reference/OrganizationDomains.md#organizationdomains-deleteadnsrecord) | `DELETE /organization-domains/{organizationDomain}/dns-records/{dnsRecord}` |
| [`getADNSRecord()`](docs/reference/OrganizationDomains.md#organizationdomains-getadnsrecord) | `GET /organization-domains/{organizationDomain}/dns-records/{dnsRecord}` |
| [`updateADNSRecord()`](docs/reference/OrganizationDomains.md#organizationdomains-updateadnsrecord) | `PUT /organization-domains/{organizationDomain}/dns-records/{dnsRecord}` |

## [scheduledCommands()](src/Resources/ScheduledCommands.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listScheduledCommands()`](docs/reference/ScheduledCommands.md#scheduledcommands-listscheduledcommands) | `GET /instances/{instance}/scheduled-commands` |
| [`createScheduledCommand()`](docs/reference/ScheduledCommands.md#scheduledcommands-createscheduledcommand) | `POST /instances/{instance}/scheduled-commands` |
| [`deleteScheduledCommand()`](docs/reference/ScheduledCommands.md#scheduledcommands-deletescheduledcommand) | `DELETE /scheduled-commands/{scheduledCommand}` |
| [`getScheduledCommand()`](docs/reference/ScheduledCommands.md#scheduledcommands-getscheduledcommand) | `GET /scheduled-commands/{scheduledCommand}` |
| [`updateScheduledCommand()`](docs/reference/ScheduledCommands.md#scheduledcommands-updatescheduledcommand) | `PATCH /scheduled-commands/{scheduledCommand}` |

## [secrets()](src/Resources/Secrets.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listSecrets()`](docs/reference/Secrets.md#secrets-listsecrets) | `GET /secrets` |
| [`createSecret()`](docs/reference/Secrets.md#secrets-createsecret) | `POST /secrets` |
| [`getSecretsPublicKey()`](docs/reference/Secrets.md#secrets-getsecretspublickey) | `GET /secrets/public-key` |
| [`deleteSecret()`](docs/reference/Secrets.md#secrets-deletesecret) | `DELETE /secrets/{secret}` |
| [`updateSecret()`](docs/reference/Secrets.md#secrets-updatesecret) | `PATCH /secrets/{secret}` |

## [usage()](src/Resources/Usage.php)

| Method | HTTP endpoint |
| --- | --- |
| [`getUsage()`](docs/reference/Usage.md#usage-getusage) | `GET /usage` |

## [webSocketApplications()](src/Resources/WebSocketApplications.php)

| Method | HTTP endpoint |
| --- | --- |
| [`deleteWebSocketApplication()`](docs/reference/WebSocketApplications.md#websocketapplications-deletewebsocketapplication) | `DELETE /websocket-applications/{websocketApplication}` |
| [`getWebSocketApplication()`](docs/reference/WebSocketApplications.md#websocketapplications-getwebsocketapplication) | `GET /websocket-applications/{websocketApplication}` |
| [`updateWebSocketApplication()`](docs/reference/WebSocketApplications.md#websocketapplications-updatewebsocketapplication) | `PATCH /websocket-applications/{websocketApplication}` |
| [`getWebSocketApplicationMetrics()`](docs/reference/WebSocketApplications.md#websocketapplications-getwebsocketapplicationmetrics) | `GET /websocket-applications/{websocketApplication}/metrics` |
| [`listWebSocketApplications()`](docs/reference/WebSocketApplications.md#websocketapplications-listwebsocketapplications) | `GET /websocket-servers/{websocketServer}/applications` |
| [`createWebSocketApplication()`](docs/reference/WebSocketApplications.md#websocketapplications-createwebsocketapplication) | `POST /websocket-servers/{websocketServer}/applications` |

## [webSocketClusters()](src/Resources/WebSocketClusters.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listWebSocketClusters()`](docs/reference/WebSocketClusters.md#websocketclusters-listwebsocketclusters) | `GET /websocket-servers` |
| [`createWebSocketCluster()`](docs/reference/WebSocketClusters.md#websocketclusters-createwebsocketcluster) | `POST /websocket-servers` |
| [`listWebSocketClusterTypes()`](docs/reference/WebSocketClusters.md#websocketclusters-listwebsocketclustertypes) | `GET /websocket-servers/types` |
| [`deleteWebSocketCluster()`](docs/reference/WebSocketClusters.md#websocketclusters-deletewebsocketcluster) | `DELETE /websocket-servers/{websocketServer}` |
| [`getWebSocketCluster()`](docs/reference/WebSocketClusters.md#websocketclusters-getwebsocketcluster) | `GET /websocket-servers/{websocketServer}` |
| [`updateWebSocketCluster()`](docs/reference/WebSocketClusters.md#websocketclusters-updatewebsocketcluster) | `PATCH /websocket-servers/{websocketServer}` |
| [`getWebSocketClusterMetrics()`](docs/reference/WebSocketClusters.md#websocketclusters-getwebsocketclustermetrics) | `GET /websocket-servers/{websocketServer}/metrics` |
| [`startWebSocketCluster()`](docs/reference/WebSocketClusters.md#websocketclusters-startwebsocketcluster) | `POST /websocket-servers/{websocketServer}/start` |
| [`stopWebSocketCluster()`](docs/reference/WebSocketClusters.md#websocketclusters-stopwebsocketcluster) | `POST /websocket-servers/{websocketServer}/stop` |

## [webhooks()](src/Resources/Webhooks.php)

| Method | HTTP endpoint |
| --- | --- |
| [`listWebhookEndpoints()`](docs/reference/Webhooks.md#webhooks-listwebhookendpoints) | `GET /environments/{environment}/webhook-endpoints` |
| [`createWebhookEndpoint()`](docs/reference/Webhooks.md#webhooks-createwebhookendpoint) | `POST /environments/{environment}/webhook-endpoints` |
| [`deleteWebhookEndpoint()`](docs/reference/Webhooks.md#webhooks-deletewebhookendpoint) | `DELETE /webhook-endpoints/{webhookEndpoint}` |
| [`getWebhookEndpoint()`](docs/reference/Webhooks.md#webhooks-getwebhookendpoint) | `GET /webhook-endpoints/{webhookEndpoint}` |
| [`updateWebhookEndpoint()`](docs/reference/Webhooks.md#webhooks-updatewebhookendpoint) | `PATCH /webhook-endpoints/{webhookEndpoint}` |
| [`listWebhookDeliveries()`](docs/reference/Webhooks.md#webhooks-listwebhookdeliveries) | `GET /webhook-endpoints/{webhookEndpoint}/deliveries` |
| [`rotateWebhookEndpointSecret()`](docs/reference/Webhooks.md#webhooks-rotatewebhookendpointsecret) | `POST /webhook-endpoints/{webhookEndpoint}/secret` |
| [`sendTestWebhookDelivery()`](docs/reference/Webhooks.md#webhooks-sendtestwebhookdelivery) | `POST /webhook-endpoints/{webhookEndpoint}/test` |
