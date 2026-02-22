System setup instructions 

Start xampp 
Press Start on Apache 
Then Start on MySQL 
Go to the project files open Setup folder and run: 
createdat.php to create database and tables on phpmyadmin 
Run SampleData to add sample data to system 
If both are run successfully, the message will inform the user. 

<!-- /////////////////////////////////////////////// -->
Login credentials for Testing 

Create an account or use existing accounts. 
Existing accounts: 
For admin login use the following: 
Email Address: admin@example.com 
Password: admin123 

For non admin side use (or anyone you would want to use):  
Email Address: john@example.com 
Password: password123 

<!-- /////////////////////////////////////////////// -->
Features implemented 

Customers can create accounts and if they forget their passwords they can generate a token to change their password. The customers can then rent a bike of their choosing their payment details will be asked. 

As an Admin the user will see two extra tabs when logged in where the pages mostly contain table data. On the Bike page they will be able to add bikes, edit them or even delete them if they don't have the bike anymore. On the customer page they can search for a customer and edit them in case the user wants to request a different change to their accounts; inactive accounts can also be deleted manually here. Lastly the rental page will work like a history table displaying all the renting's that have happened, this is where they can mark bikes for return when they are received. They can also manually make a booking here if a company member would like to rent a bike free of charge. This in the end will help the company to keep track of where the bikes are even if it is an in-house action. 

We then have the home page where we can brag about how many bikes we have and how many of them are rented out by our customers at the current time. 