INSERT INTO roles(name,label) VALUES ('super_admin','Super Admin'),('support_engineer','Support Engineer'),('customer_admin','Customer Admin'),('customer_user','Customer User');
INSERT INTO customers(customer_code,company_name,email,primary_contact,mobile,city,state,country,status) VALUES ('CUST-001','Contoso India Pvt Ltd','itadmin@contoso.example','Asha Sharma','9999999999','Mumbai','Maharashtra','India','active');
INSERT INTO users(role_id,customer_id,name,email,password_hash,active) VALUES
(1,NULL,'Coreenact Admin','admin@coreenact.com','$2y$12$YCR2O1rSt7tV3ywa2NnoqOs7tLv1JyaqRNcjA9e7CBHuL6FjQ3oRK',1),
(2,NULL,'Support Engineer','engineer@coreenact.com','$2y$12$YCR2O1rSt7tV3ywa2NnoqOs7tLv1JyaqRNcjA9e7CBHuL6FjQ3oRK',1),
(3,1,'Contoso Admin','customer@contoso.example','$2y$12$YCR2O1rSt7tV3ywa2NnoqOs7tLv1JyaqRNcjA9e7CBHuL6FjQ3oRK',1);
INSERT INTO contracts(customer_id,contract_start,contract_end,amc_type,allocated_hours,consumed_hours,balance_hours,status) VALUES (1,CURDATE(),DATE_ADD(CURDATE(), INTERVAL 1 YEAR),'hours_based',100,0,100,'active');
INSERT INTO sla_rules(priority,response_hours,resolution_hours) VALUES ('Critical',1,4),('High',4,8),('Medium',8,24),('Low',24,48);
INSERT INTO knowledgebase(category,title,body) VALUES ('Business Central','User Creation','Steps to create and assign a user in Microsoft Dynamics 365 Business Central.'),('Business Central','Posting Setup','Checklist for reviewing posting groups and number series.'),('Business Central','Approval Workflow','How to configure approval users, limits, and workflow events.');
