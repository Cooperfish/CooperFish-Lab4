#!/bin/bash

LOGFILE="run_log.txt"
 
echo "Compiling..." | tee -a $LOGFILE
if make; then
	echo "Compilation successful." | tee -a $LOGFILE
	echo "Enter a number:" | tee -a $LOGFILE
	./isOddApp | tee -a $LOGFILE
else
	echo "Compilation failed!" | tee -a $LOGFILE
	exit 1
fi